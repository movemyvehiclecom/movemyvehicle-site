<?php
// Realistic side-view vehicles (all face right). Wheels are grouped as .wheel
// and bodies as .vbody so CSS can spin/bounce them.
// This partial is included more than once per page, so the shared gradients
// are printed only the first time, in an svg that is never display:none
// (gradients inside a display:none svg don't render in Chrome/Firefox).
if (!defined('MMV_VEHICLE_DEFS')):
  define('MMV_VEHICLE_DEFS', true);
?>
<svg class="vehicle-defs" width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
  <defs>
    <linearGradient id="vg-paint" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0" stop-color="#ffb07a"/>
      <stop offset="0.35" stop-color="#f47a24"/>
      <stop offset="0.7" stop-color="#e05a02"/>
      <stop offset="1" stop-color="#9c3c00"/>
    </linearGradient>
    <linearGradient id="vg-glass" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="#cfe6ff"/>
      <stop offset="0.45" stop-color="#5d86ad"/>
      <stop offset="1" stop-color="#1b3047"/>
    </linearGradient>
    <radialGradient id="vg-rim" cx="0.4" cy="0.35" r="0.75">
      <stop offset="0" stop-color="#ffffff"/>
      <stop offset="0.5" stop-color="#c3cad2"/>
      <stop offset="1" stop-color="#6b7580"/>
    </radialGradient>
    <linearGradient id="vg-chrome" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0" stop-color="#f4f6f8"/>
      <stop offset="0.5" stop-color="#9aa4ae"/>
      <stop offset="1" stop-color="#5b646d"/>
    </linearGradient>
    <linearGradient id="vg-cab" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0" stop-color="#ffffff"/>
      <stop offset="0.6" stop-color="#dfe6ee"/>
      <stop offset="1" stop-color="#a9b6c4"/>
    </linearGradient>
    <linearGradient id="vg-dark" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0" stop-color="#4a525c"/>
      <stop offset="1" stop-color="#15191e"/>
    </linearGradient>
    <linearGradient id="vg-silver" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0" stop-color="#f3f5f7"/>
      <stop offset="0.6" stop-color="#b9c2cb"/>
      <stop offset="1" stop-color="#7d8792"/>
    </linearGradient>
    <linearGradient id="vg-red" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0" stop-color="#ff6b6b"/>
      <stop offset="0.6" stop-color="#d42020"/>
      <stop offset="1" stop-color="#8a1010"/>
    </linearGradient>
    <radialGradient id="vg-light" cx="0.5" cy="0.5" r="0.5">
      <stop offset="0" stop-color="#ffffff"/>
      <stop offset="1" stop-color="#ffe7a3"/>
    </radialGradient>
  </defs>
</svg>
<?php endif; ?>
<svg data-vehicle="car" viewBox="0 0 240 140" aria-hidden="true">
  <ellipse cx="121" cy="130" rx="108" ry="6" fill="rgba(0,0,0,0.4)"/>
  <g class="vbody">
    <!-- wheel arches -->
    <circle cx="62" cy="112" r="22" fill="#0d1116"/>
    <circle cx="184" cy="112" r="22" fill="#0d1116"/>
    <!-- body -->
    <path d="M14,104 C14,92 18,86 30,84 L64,80 C76,66 94,53 114,51 L152,51 C170,51 183,61 195,76 L214,80 C224,82 228,90 228,100 L228,108 C228,112 225,114 221,114 L208,114 A24,24 0 0 0 160,114 L86,114 A24,24 0 0 0 38,114 L20,114 C16,114 14,111 14,108 Z" fill="url(#vg-paint)"/>
    <!-- roof highlight -->
    <path d="M80,78 C90,64 100,57 114,55 L152,55 C166,55 176,63 186,76" fill="none" stroke="rgba(255,255,255,0.45)" stroke-width="1.5"/>
    <!-- windows -->
    <path d="M78,80 C88,67 99,59 114,58 L131,58 L131,80 Z" fill="url(#vg-glass)"/>
    <path d="M137,58 L151,58 C164,58 174,66 183,79 L137,80 Z" fill="url(#vg-glass)"/>
    <path d="M86,78 C94,68 102,62 112,61" fill="none" stroke="rgba(255,255,255,0.6)" stroke-width="2" stroke-linecap="round"/>
    <!-- shoulder line, doors, handles -->
    <path d="M28,90 L216,88" stroke="rgba(255,255,255,0.55)" stroke-width="1.5"/>
    <path d="M98,82 L96,112 M134,81 L134,112 M172,81 C174,92 172,104 168,112" fill="none" stroke="rgba(0,0,0,0.28)" stroke-width="1.2"/>
    <rect x="114" y="91" width="10" height="2.5" rx="1.2" fill="rgba(0,0,0,0.35)"/>
    <rect x="152" y="91" width="10" height="2.5" rx="1.2" fill="rgba(0,0,0,0.35)"/>
    <!-- mirror -->
    <path d="M180,76 L188,74 L190,80 L182,81 Z" fill="#c24d02"/>
    <!-- sill and bumpers -->
    <path d="M86,108 L160,108 L160,114 L86,114 Z" fill="rgba(0,0,0,0.25)"/>
    <path d="M212,104 L229,104 L228,110 C228,112 225,114 221,114 L210,114 Z" fill="url(#vg-dark)"/>
    <path d="M14,104 L30,104 L32,114 L20,114 C16,114 14,111 14,108 Z" fill="url(#vg-dark)"/>
    <!-- lights -->
    <path d="M214,84 L226,88 L226,94 L212,92 Z" fill="url(#vg-light)"/>
    <ellipse cx="226" cy="91" rx="8" ry="4" fill="rgba(255,236,170,0.35)"/>
    <path d="M14,90 L22,88 L22,95 L14,96 Z" fill="#e01b1b"/>
  </g>
  <g class="wheel">
    <circle cx="62" cy="112" r="19" fill="#111417"/>
    <circle cx="62" cy="112" r="17" fill="none" stroke="#2b3036" stroke-width="2"/>
    <circle cx="62" cy="112" r="12" fill="url(#vg-rim)"/>
    <path d="M62,112 L62,101 M62,112 L72.5,108.6 M62,112 L68.5,121 M62,112 L55.5,121 M62,112 L51.5,108.6" stroke="#5b646d" stroke-width="3" stroke-linecap="round"/>
    <circle cx="62" cy="112" r="3.2" fill="#2b3036"/>
  </g>
  <g class="wheel">
    <circle cx="184" cy="112" r="19" fill="#111417"/>
    <circle cx="184" cy="112" r="17" fill="none" stroke="#2b3036" stroke-width="2"/>
    <circle cx="184" cy="112" r="12" fill="url(#vg-rim)"/>
    <path d="M184,112 L184,101 M184,112 L194.5,108.6 M184,112 L190.5,121 M184,112 L177.5,121 M184,112 L173.5,108.6" stroke="#5b646d" stroke-width="3" stroke-linecap="round"/>
    <circle cx="184" cy="112" r="3.2" fill="#2b3036"/>
  </g>
</svg>
<svg data-vehicle="bike" viewBox="0 0 240 140" aria-hidden="true">
  <ellipse cx="121" cy="130" rx="100" ry="5" fill="rgba(0,0,0,0.4)"/>
  <g class="wheel">
    <circle cx="58" cy="106" r="24" fill="#111417"/>
    <circle cx="58" cy="106" r="17" fill="url(#vg-rim)"/>
    <circle cx="58" cy="106" r="12" fill="#2b3036"/>
    <path d="M58,106 L58,90 M58,106 L73.2,101 M58,106 L67.4,119 M58,106 L48.6,119 M58,106 L42.8,101" stroke="#c3cad2" stroke-width="3.5" stroke-linecap="round"/>
    <circle cx="58" cy="106" r="4" fill="#c3cad2"/>
  </g>
  <g class="wheel">
    <circle cx="186" cy="106" r="24" fill="#111417"/>
    <circle cx="186" cy="106" r="17" fill="url(#vg-rim)"/>
    <circle cx="186" cy="106" r="12" fill="#2b3036"/>
    <path d="M186,106 L186,90 M186,106 L201.2,101 M186,106 L195.4,119 M186,106 L176.6,119 M186,106 L170.8,101" stroke="#c3cad2" stroke-width="3.5" stroke-linecap="round"/>
    <circle cx="186" cy="106" r="4" fill="#c3cad2"/>
  </g>
  <g class="vbody">
    <!-- swingarm, fork -->
    <path d="M58,106 L112,96" stroke="url(#vg-dark)" stroke-width="7" stroke-linecap="round"/>
    <path d="M186,106 L166,56" stroke="url(#vg-chrome)" stroke-width="6" stroke-linecap="round"/>
    <!-- exhaust -->
    <path d="M118,104 L84,98 L64,92" fill="none" stroke="url(#vg-chrome)" stroke-width="6" stroke-linecap="round"/>
    <path d="M60,88 L76,92 L74,100 L58,96 Z" fill="url(#vg-chrome)"/>
    <!-- engine -->
    <rect x="98" y="80" width="46" height="28" rx="6" fill="url(#vg-dark)"/>
    <path d="M104,86 L138,86 M104,92 L138,92 M104,98 L138,98" stroke="#6b7580" stroke-width="1.5"/>
    <!-- tail and seat -->
    <path d="M36,64 L64,68 L66,80 L44,76 Z" fill="url(#vg-paint)"/>
    <path d="M36,64 L42,65 L42,70 L37,69 Z" fill="#e01b1b"/>
    <path d="M60,70 C74,64 90,64 104,66 L102,76 C86,76 72,78 60,80 Z" fill="#14181d"/>
    <!-- tank + fairing -->
    <path d="M100,68 C108,56 130,52 152,54 L168,52 C182,54 196,64 202,80 L182,86 C168,88 154,94 144,98 L120,98 C112,90 104,80 100,68 Z" fill="url(#vg-paint)"/>
    <path d="M110,66 C120,58 136,56 150,58" fill="none" stroke="rgba(255,255,255,0.55)" stroke-width="2" stroke-linecap="round"/>
    <path d="M150,72 L176,70 L170,86 L146,90 Z" fill="#14181d" opacity="0.85"/>
    <!-- windscreen, bars, headlight -->
    <path d="M166,52 L180,40 L188,46 L176,56 Z" fill="url(#vg-glass)"/>
    <path d="M164,54 L152,50" stroke="#14181d" stroke-width="3.5" stroke-linecap="round"/>
    <path d="M194,66 L203,70 L200,77 L191,74 Z" fill="url(#vg-light)"/>
    <ellipse cx="203" cy="73" rx="7" ry="4" fill="rgba(255,236,170,0.35)"/>
  </g>
</svg>
<svg data-vehicle="dealer" viewBox="0 0 240 140" aria-hidden="true">
  <ellipse cx="121" cy="131" rx="112" ry="5" fill="rgba(0,0,0,0.4)"/>
  <g class="vbody">
    <!-- chassis -->
    <rect x="12" y="106" width="214" height="7" rx="2" fill="url(#vg-dark)"/>
    <!-- carrier frame: two decks and posts -->
    <rect x="12" y="100" width="164" height="5" fill="url(#vg-chrome)"/>
    <rect x="12" y="64" width="164" height="4" fill="url(#vg-chrome)"/>
    <path d="M16,64 L16,106 M64,64 L64,106 M112,64 L112,106 M160,64 L160,106" stroke="#8a98a8" stroke-width="4"/>
    <path d="M16,68 L64,100 M64,68 L112,100 M112,68 L160,100" stroke="rgba(170,184,198,0.55)" stroke-width="1.5"/>
    <!-- cars on the upper deck -->
    <g transform="translate(20,26) scale(0.29)">
      <path d="M14,104 C14,92 18,86 30,84 L64,80 C76,66 94,53 114,51 L152,51 C170,51 183,61 195,76 L214,80 C224,82 228,90 228,100 L228,108 C228,112 225,114 221,114 L20,114 C16,114 14,111 14,108 Z" fill="url(#vg-red)"/>
      <path d="M78,80 C88,67 99,59 114,58 L131,58 L131,80 Z M137,58 L151,58 C164,58 174,66 183,79 L137,80 Z" fill="url(#vg-glass)"/>
      <circle cx="62" cy="112" r="18" fill="#111417"/><circle cx="62" cy="112" r="9" fill="#c3cad2"/>
      <circle cx="184" cy="112" r="18" fill="#111417"/><circle cx="184" cy="112" r="9" fill="#c3cad2"/>
    </g>
    <g transform="translate(90,26) scale(0.29)">
      <path d="M14,104 C14,92 18,86 30,84 L64,80 C76,66 94,53 114,51 L152,51 C170,51 183,61 195,76 L214,80 C224,82 228,90 228,100 L228,108 C228,112 225,114 221,114 L20,114 C16,114 14,111 14,108 Z" fill="url(#vg-silver)"/>
      <path d="M78,80 C88,67 99,59 114,58 L131,58 L131,80 Z M137,58 L151,58 C164,58 174,66 183,79 L137,80 Z" fill="url(#vg-glass)"/>
      <circle cx="62" cy="112" r="18" fill="#111417"/><circle cx="62" cy="112" r="9" fill="#c3cad2"/>
      <circle cx="184" cy="112" r="18" fill="#111417"/><circle cx="184" cy="112" r="9" fill="#c3cad2"/>
    </g>
    <!-- cars on the lower deck -->
    <g transform="translate(20,62) scale(0.29)">
      <path d="M14,104 C14,92 18,86 30,84 L64,80 C76,66 94,53 114,51 L152,51 C170,51 183,61 195,76 L214,80 C224,82 228,90 228,100 L228,108 C228,112 225,114 221,114 L20,114 C16,114 14,111 14,108 Z" fill="url(#vg-paint)"/>
      <path d="M78,80 C88,67 99,59 114,58 L131,58 L131,80 Z M137,58 L151,58 C164,58 174,66 183,79 L137,80 Z" fill="url(#vg-glass)"/>
      <circle cx="62" cy="112" r="18" fill="#111417"/><circle cx="62" cy="112" r="9" fill="#c3cad2"/>
      <circle cx="184" cy="112" r="18" fill="#111417"/><circle cx="184" cy="112" r="9" fill="#c3cad2"/>
    </g>
    <g transform="translate(90,62) scale(0.29)">
      <path d="M14,104 C14,92 18,86 30,84 L64,80 C76,66 94,53 114,51 L152,51 C170,51 183,61 195,76 L214,80 C224,82 228,90 228,100 L228,108 C228,112 225,114 221,114 L20,114 C16,114 14,111 14,108 Z" fill="url(#vg-silver)"/>
      <path d="M78,80 C88,67 99,59 114,58 L131,58 L131,80 Z M137,58 L151,58 C164,58 174,66 183,79 L137,80 Z" fill="url(#vg-glass)"/>
      <circle cx="62" cy="112" r="18" fill="#111417"/><circle cx="62" cy="112" r="9" fill="#c3cad2"/>
      <circle cx="184" cy="112" r="18" fill="#111417"/><circle cx="184" cy="112" r="9" fill="#c3cad2"/>
    </g>
    <!-- cab -->
    <path d="M178,62 L204,62 C212,62 217,66 221,74 L228,90 L228,110 L178,110 Z" fill="url(#vg-cab)"/>
    <path d="M194,67 L205,67 C210,67 213,70 216,76 L221,88 L194,88 Z" fill="url(#vg-glass)"/>
    <path d="M198,70 L206,70" stroke="rgba(255,255,255,0.7)" stroke-width="2" stroke-linecap="round"/>
    <path d="M178,62 L178,110" stroke="#9aa6b2" stroke-width="2"/>
    <rect x="178" y="94" width="50" height="5" fill="#f06203"/>
    <path d="M190,92 L190,108" stroke="rgba(0,0,0,0.2)" stroke-width="1.2"/>
    <rect x="223" y="99" width="6" height="9" rx="1" fill="url(#vg-dark)"/>
    <path d="M222,88 L229,88 L229,94 L223,94 Z" fill="url(#vg-light)"/>
    <ellipse cx="229" cy="91" rx="7" ry="4" fill="rgba(255,236,170,0.35)"/>
    <rect x="176" y="108" width="54" height="5" rx="2" fill="url(#vg-dark)"/>
    <path d="M12,96 L16,96 L16,102 L12,102 Z" fill="#e01b1b"/>
  </g>
  <g class="wheel">
    <circle cx="36" cy="118" r="12" fill="#111417"/>
    <circle cx="36" cy="118" r="7" fill="url(#vg-rim)"/>
    <path d="M36,118 L36,112 M36,118 L41.2,121 M36,118 L30.8,121" stroke="#5b646d" stroke-width="2" stroke-linecap="round"/>
  </g>
  <g class="wheel">
    <circle cx="66" cy="118" r="12" fill="#111417"/>
    <circle cx="66" cy="118" r="7" fill="url(#vg-rim)"/>
    <path d="M66,118 L66,112 M66,118 L71.2,121 M66,118 L60.8,121" stroke="#5b646d" stroke-width="2" stroke-linecap="round"/>
  </g>
  <g class="wheel">
    <circle cx="204" cy="118" r="12" fill="#111417"/>
    <circle cx="204" cy="118" r="7" fill="url(#vg-rim)"/>
    <path d="M204,118 L204,112 M204,118 L209.2,121 M204,118 L198.8,121" stroke="#5b646d" stroke-width="2" stroke-linecap="round"/>
  </g>
</svg>
