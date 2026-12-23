/*
 * ترجمة نصوص الواجهة (عربي/إنجليزي).
 * النصوص مكتوبة بالعربي بالكود: t("نص") بترجع النص نفسه بالعربي، وترجمته من i18n/en.json لما تكون الصفحة إنجليزي.
 * لغة الصفحة من <html lang> (بيحطها Laravel حسب زر اللغة).
 * t("قبل :n دقيقة", { n: 5 }) بتبدّل :n بالقيمة.
 */
import en from "../i18n/en.json";

export const LANG = document.documentElement.lang === "en" ? "en" : "ar";
export const isEn = LANG === "en";
const DICT = isEn ? en : {};

export const t = (s, rep) => {
  let out = DICT[s] ?? s;
  if (rep) for (const k of Object.keys(rep)) out = out.split(":" + k).join(rep[k]);
  return out;
};

/* لغة التواريخ والأرقام: أرقام إنجليزية بالحالتين */
export const DATE_LOCALE = isEn ? "en-GB" : "ar-EG-u-nu-latn";
