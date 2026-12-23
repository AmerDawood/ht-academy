/*
 * البيانات والروابط اللي بيمررها Laravel للصفحة.
 * الدورات والتخصصات من قاعدة البيانات (App\Support\Courses)، والأسئلة الشائعة من محتوى الموقع،
 * والروابط تنبني من routes/web.php (شوف resources/views/components/layouts/partials/scripts.blade.php).
 */
const HTA = window.HTA || {};
const D = HTA.data || {};

export const C = D.courses || [];
export const CATS = D.categories || [];
export const LEVELS = D.levels || [];
export const MODES = D.modes || [];
export const FAQ = D.faq || [];
/* حالة الطالب المسجّل دخوله بالدورات اللي قدّم عليها: { slug: "pending" | "active" | "graduated" | "suspended" } */
export const MINE = HTA.mine || {};

export const catName = id => (CATS.find(c => c.id === id) || {}).t || "";

const R = HTA.routes || {};
const ASSET = (HTA.asset || "/assets").replace(/\/$/, "");

export const asset = p => `${ASSET}/${p}`;
/* صورة دورة: رقم صورة جاهزة (01..10) أو رابط صورة مرفوعة من لوحة الإدارة */
export const img = (n, s) => /^(https?:)?\/\//.test(String(n)) || String(n).startsWith("/") ? n : asset(`img/photos/${n}${s ? "-s" : ""}.webp`);

export const url = {
  courses: () => R.courses || "/courses",
  course: id => (R.course || "/courses/__ID__").replace("__ID__", encodeURIComponent(id)),
  enroll: id => (R.enroll || "/enroll/__ID__").replace("__ID__", encodeURIComponent(id)),
  enrollPost: () => R.enrollPost || "/enroll",
  contactPost: () => R.contactPost || "/contact",
  login: () => R.login || "/login",
  register: () => R.register || "/register",
  dashboard: () => R.dashboard || "/dashboard",
  learn: id => (R.learn || "/dashboard/courses/__ID__").replace("__ID__", encodeURIComponent(id)),
};

/* الدورة الحالية: من رابط الصفحة (/courses/{id}) أو من # في آخر الرابط */
export const currentCourseId = () => location.hash.slice(1) || document.body.dataset.course || "";
