/*
 * حقول رقم الجوال: مكتبة intl-tel-input (علم الدولة + رمزها + بحث بالدول بالعربي).
 * أي <input data-intl> بيتحول تلقائيًا. phoneValue بترجع الرقم كامل بالرمز الدولي (+970599...).
 */
import intlTelInput from 'intl-tel-input';
import ar from 'intl-tel-input/locale/ar';
import 'intl-tel-input/styles';
import { isPhone } from './forms.js';

export function initPhones(root = document) {
  root.querySelectorAll('input[data-intl]').forEach(el => {
    if (intlTelInput.getInstance(el)) return;
    intlTelInput(el, {
      initialCountry: el.dataset.country || 'ps',
      countryOrder: ['ps', 'il', 'eg', 'jo'],
      separateDialCode: true,
      countrySearch: true,
      countryNameLocale: 'ar',
      uiTranslations: ar,
      loadUtils: () => import('intl-tel-input/utils'),
    });
  });
}

/** يعبّي رقم محفوظ (مثل +970 599...) بالحقل */
export function setPhone(el, value) {
  const iti = el && intlTelInput.getInstance(el);
  if (iti) iti.setNumber(value); else if (el) el.value = value;
}

/** الرقم كامل بالرمز الدولي، وإذا المكتبة ما اشتغلت بيرجع اللي انكتب */
export function phoneValue(el) {
  const iti = el && intlTelInput.getInstance(el);
  if (!iti) return el ? el.value.trim() : '';
  const n = iti.getNumber();
  if (n) return n;
  const c = iti.getSelectedCountryData();
  return ((c && c.dialCode ? '+' + c.dialCode + ' ' : '') + el.value.trim()).trim();
}

/** صحة الرقم حسب الدولة المختارة (وإذا ملفات التحقق لسا ما وصلت: 8 لـ 10 أرقام) */
export function phoneOk(el) {
  const iti = el && intlTelInput.getInstance(el);
  const v = iti ? iti.isValidNumber() : null;
  return v === null || v === undefined ? isPhone(el.value) : v;
}
