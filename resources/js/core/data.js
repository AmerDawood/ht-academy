/*
 * البيانات والروابط اللي بيمررها Laravel للصفحة.
 * الدورات والتخصصات والأسئلة الشائعة موجودة في config/courses.php،
 * والروابط تنبني من routes/web.php (شوف resources/views/components/layouts/partials/scripts.blade.php).
 */
const HTA = window.HTA || {};
const D = HTA.data || {};

export const C = D.courses || [];
export const CATS = D.categories || [];
export const LEVELS = D.levels || [];
export const MODES = D.modes || [];
export const FAQ = D.faq || [];

export const catName = id => (CATS.find(c => c.id === id) || {}).t || "";

const R = HTA.routes || {};
const ASSET = (HTA.asset || "/assets").replace(/\/$/, "");

export const asset = p => `${ASSET}/${p}`;
export const img = (n, s) => asset(`img/photos/${n}${s ? "-s" : ""}.webp`);

export const url = {
  courses: () => R.courses || "/courses",
  course: id => (R.course || "/courses/__ID__").replace("__ID__", encodeURIComponent(id)),
  enroll: id => (R.enroll || "/enroll/__ID__").replace("__ID__", encodeURIComponent(id)),
};

/* الدورة الحالية: من رابط الصفحة (/courses/{id}) أو من # في آخر الرابط */
export const currentCourseId = () => location.hash.slice(1) || document.body.dataset.course || "";
