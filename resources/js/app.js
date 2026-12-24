/*
 * نقطة الدخول للـ JavaScript (تُحمّل عبر @vite في الـ layout).
 * كل صفحة إلها ملف في resources/js/pages، وبيشتغل حسب data-page على <body>.
 */
import "./components/upload.js";
import initHeader from './components/header.js';
import initFaq from './components/faq.js';
import { initPasswordToggles } from './components/forms.js';
import initSlides from './components/slides.js';
import initToc from './components/toc.js';
import initScrollbar from './components/scrollbar.js';
import { watch } from './components/reveal.js';
import { $$ } from './core/dom.js';
import { initPhones } from './components/phone.js';

import home from './pages/home.js';
import courses from './pages/courses.js';
import course from './pages/course.js';
import contact from './pages/contact.js';
import login from './pages/login.js';
import register from './pages/register.js';
import enroll from './pages/enroll.js';
import trainer from './pages/trainer.js';

const pages = { home, courses, course, contact, login, register, enroll, trainer };

initHeader();
initFaq();

initPasswordToggles();
initPhones();

const page = document.body.dataset.page;
pages[page]?.();

initSlides();
initToc();
initScrollbar();

$$("[data-year]").forEach(y => y.textContent = new Date().getFullYear());
watch();
