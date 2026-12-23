<?php

namespace App\Support;

use App\Models\CourseTask;
use App\Models\TaskQuestion;
use App\Models\TaskSubmission;
use Illuminate\Validation\ValidationException;

/** الاختبارات جوّا المنصة: حفظ الأسئلة من لوحة الإدارة، وتصحيح إجابات الطالب */
class Quiz
{
    /**
     * بيحفظ أسئلة الاختبار من JSON النافذة: [{id?, type, text, options[], correct[], points}]
     * السؤال الموجود بيضل بنفس رقمه (عشان إجابات الطلاب القديمة)، والمحذوف بينشال. بيرجع مجموع العلامات.
     */
    public static function save(CourseTask $task, mixed $json): int
    {
        $list = is_string($json) ? json_decode($json, true) : $json;
        if (! is_array($list) || $list === []) {
            throw ValidationException::withMessages(['qs' => __('أضف سؤال واحد على الأقل للاختبار.')]);
        }

        $rows = [];
        foreach (array_values($list) as $i => $q) {
            $n = $i + 1;
            $type = in_array($q['type'] ?? '', array_keys(TaskQuestion::TYPES), true) ? $q['type'] : 'single';
            $text = trim((string) ($q['text'] ?? ''));
            if ($text === '') {
                throw ValidationException::withMessages(['qs' => __('اكتب نص السؤال رقم :n.', ['n' => $n])]);
            }
            $options = $type === 'tf' ? null : array_values(array_filter(array_map(fn ($o) => trim((string) $o), (array) ($q['options'] ?? [])), fn ($o) => $o !== ''));
            $correct = [];
            if ($type === 'short') {
                $model = trim((string) (($q['correct'] ?? [])[0] ?? ''));
                $correct = $model !== '' ? [$model] : [];
                $options = null;
            } else {
                $max = $type === 'tf' ? 2 : count($options);
                if (in_array($type, ['single', 'multi'], true) && $max < 2) {
                    throw ValidationException::withMessages(['qs' => __('السؤال رقم :n بده خيارين على الأقل.', ['n' => $n])]);
                }
                $correct = collect((array) ($q['correct'] ?? []))->map(fn ($v) => (int) $v)->filter(fn ($v) => $v >= 0 && $v < $max)->unique()->values()->all();
                if ($correct === []) {
                    throw ValidationException::withMessages(['qs' => __('حدّد الإجابة الصحيحة للسؤال رقم :n.', ['n' => $n])]);
                }
                if ($type !== 'multi') {
                    $correct = [$correct[0]];
                }
            }
            $rows[] = ['id' => (int) ($q['id'] ?? 0), 'sort' => $i, 'type' => $type, 'text' => mb_substr($text, 0, 2000),
                'options' => $options, 'correct' => $correct, 'points' => max(1, min(100, (int) ($q['points'] ?? 1)))];
        }

        $keep = [];
        foreach ($rows as $r) {
            $id = $r['id'];
            unset($r['id']);
            $q = $id ? $task->questions()->whereKey($id)->first() : null;
            $q ? $q->update($r) : ($q = $task->questions()->create($r));
            $keep[] = $q->id;
        }
        $task->questions()->whereNotIn('id', $keep)->delete();

        return (int) array_sum(array_column($rows, 'points'));
    }

    /** بيصحح إجابات الطالب: العلامة التلقائية، وهل في أسئلة بدها تصحيح المدرّب */
    public static function grade(CourseTask $task, array $answers): array
    {
        $score = 0;
        $manual = false;
        foreach ($task->questions as $q) {
            $ok = $q->check($answers[$q->id] ?? null);
            if ($ok === null) {
                $manual = true;
            } elseif ($ok) {
                $score += $q->points;
            }
        }

        return [$score, $manual];
    }

    /** الإجابات للعرض (للمدرّب وللطالب بعد التسليم): نص السؤال، إجابته، الصح، وهل صح */
    public static function review(CourseTask $task, ?TaskSubmission $sub): array
    {
        $answers = $sub?->answers ?? [];

        return $task->questions->map(function (TaskQuestion $q) use ($answers) {
            $a = $answers[$q->id] ?? null;
            $choices = $q->choices();
            $pick = fn ($v) => collect((array) $v)->map(fn ($i) => $choices[(int) $i] ?? null)->filter()->implode(__('، '));

            return [
                'id' => $q->id, 'type' => $q->type, 'text' => $q->text, 'points' => $q->points, 'choices' => $choices,
                'given' => $q->type === 'short' ? trim((string) $a) : $pick($a),
                'givenIdx' => $q->type === 'short' ? [] : collect((array) $a)->map(fn ($v) => (int) $v)->all(),
                'right' => $q->type === 'short' ? (string) (($q->correct ?? [])[0] ?? '') : $pick($q->correct),
                'rightIdx' => $q->type === 'short' ? [] : array_map('intval', $q->correct ?? []),
                'ok' => $q->check($a),
            ];
        })->all();
    }
}
