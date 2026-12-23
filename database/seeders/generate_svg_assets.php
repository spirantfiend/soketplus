<?php

$dirProducts = __DIR__ . '/public/images/products';
$dirBrands = __DIR__ . '/public/images/brands';
$dirCategories = __DIR__ . '/public/images/categories';

@mkdir($dirProducts, 0777, true);
@mkdir($dirBrands, 0777, true);
@mkdir($dirCategories, 0777, true);

// 1. Products SVGs
$productSVGs = [
    'mcb.svg' => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 400" width="100%" height="100%">
  <defs>
    <linearGradient id="bgGrad" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#f8fafc"/>
      <stop offset="100%" stop-color="#e2e8f0"/>
    </linearGradient>
    <linearGradient id="breakerGrad" x1="0%" y1="0%" x2="0%" y2="100%">
      <stop offset="0%" stop-color="#ffffff"/>
      <stop offset="100%" stop-color="#cbd5e1"/>
    </linearGradient>
    <linearGradient id="toggleGrad" x1="0%" y1="0%" x2="0%" y2="100%">
      <stop offset="0%" stop-color="#0047ba"/>
      <stop offset="100%" stop-color="#002a70"/>
    </linearGradient>
    <linearGradient id="accentGrad" x1="0%" y1="0%" x2="100%" y2="0%">
      <stop offset="0%" stop-color="#f35e17"/>
      <stop offset="100%" stop-color="#ff7a38"/>
    </linearGradient>
  </defs>
  <rect width="400" height="400" fill="url(#bgGrad)" rx="24"/>
  <rect x="20" y="20" width="360" height="360" rx="20" fill="none" stroke="#e2e8f0" stroke-width="2"/>
  
  <!-- DIN Rail MCB Body -->
  <rect x="130" y="50" width="140" height="300" rx="12" fill="url(#breakerGrad)" stroke="#94a3b8" stroke-width="3"/>
  <!-- Top Terminal -->
  <rect x="160" y="30" width="80" height="30" rx="4" fill="#64748b" stroke="#475569" stroke-width="2"/>
  <circle cx="200" cy="45" r="8" fill="#334155"/>
  <!-- Bottom Terminal -->
  <rect x="160" y="340" width="80" height="30" rx="4" fill="#64748b" stroke="#475569" stroke-width="2"/>
  <circle cx="200" cy="355" r="8" fill="#334155"/>
  
  <!-- VisiTrip Status Window -->
  <rect x="165" y="100" width="70" height="24" rx="4" fill="#0f172a"/>
  <rect x="170" y="104" width="28" height="16" rx="2" fill="#22c55e"/>
  <text x="184" y="116" font-size="9" fill="#ffffff" font-family="Arial" font-weight="bold" text-anchor="middle">ON</text>
  <rect x="202" y="104" width="28" height="16" rx="2" fill="#ef4444" opacity="0.3"/>
  
  <!-- Actuator Toggle Switch -->
  <rect x="170" y="145" width="60" height="55" rx="8" fill="url(#toggleGrad)" stroke="#003996" stroke-width="2"/>
  <path d="M175 160 L225 160" stroke="#60a5fa" stroke-width="3" stroke-linecap="round"/>
  <path d="M175 172 L225 172" stroke="#60a5fa" stroke-width="3" stroke-linecap="round"/>
  <circle cx="200" cy="188" r="4" fill="#ffffff"/>
  
  <!-- Specifications Printing -->
  <rect x="150" y="225" width="100" height="85" rx="6" fill="#f8fafc" stroke="#e2e8f0"/>
  <text x="200" y="244" font-size="14" fill="#0f172a" font-family="Arial" font-weight="900" text-anchor="middle">iC60N</text>
  <text x="200" y="262" font-size="12" fill="#0047ba" font-family="Arial" font-weight="bold" text-anchor="middle">C 16A</text>
  <rect x="165" y="272" width="70" height="16" rx="3" fill="#f35e17"/>
  <text x="200" y="284" font-size="10" fill="#ffffff" font-family="Arial" font-weight="bold" text-anchor="middle">6000 A</text>
  <text x="200" y="302" font-size="9" fill="#64748b" font-family="Arial" text-anchor="middle">230V~ 50Hz</text>
  
  <!-- Certification Badge -->
  <circle cx="80" cy="80" r="30" fill="#0047ba" opacity="0.1"/>
  <text x="80" y="85" font-size="11" fill="#0047ba" font-family="Arial" font-weight="bold" text-anchor="middle">IEC/CE</text>
</svg>
SVG,

    'socket.svg' => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 400" width="100%" height="100%">
  <defs>
    <linearGradient id="socketPlate" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#ffffff"/>
      <stop offset="100%" stop-color="#f1f5f9"/>
    </linearGradient>
  </defs>
  <rect width="400" height="400" fill="#f8fafc" rx="24"/>
  <!-- Outer Bezel Frame -->
  <rect x="60" y="60" width="280" height="280" rx="24" fill="url(#socketPlate)" stroke="#cbd5e1" stroke-width="4"/>
  <rect x="75" y="75" width="250" height="250" rx="16" fill="#ffffff" stroke="#e2e8f0" stroke-width="2"/>
  
  <!-- Left Side: Power Switch -->
  <rect x="95" y="115" width="80" height="100" rx="8" fill="#f8fafc" stroke="#94a3b8" stroke-width="2"/>
  <path d="M100 165 L170 165" stroke="#cbd5e1" stroke-width="2"/>
  <!-- Neon Indicator -->
  <circle cx="135" cy="135" r="5" fill="#f35e17"/>
  <circle cx="135" cy="135" r="9" fill="#f35e17" opacity="0.3"/>
  <text x="135" y="195" font-size="11" fill="#0047ba" font-family="Arial" font-weight="bold" text-anchor="middle">ON</text>

  <!-- Right Side: Universal Socket Aperture -->
  <rect x="195" y="105" width="115" height="120" rx="12" fill="#f1f5f9" stroke="#cbd5e1" stroke-width="2"/>
  <!-- Earth Pin Hole (UK 3-pin) -->
  <rect x="245" y="120" width="15" height="25" rx="3" fill="#334155"/>
  <!-- Neutral & Live Pin Holes -->
  <rect x="215" y="165" width="25" height="14" rx="3" fill="#334155"/>
  <rect x="265" y="165" width="25" height="14" rx="3" fill="#334155"/>
  <!-- Round Pin Center Hole (Euro/Universal) -->
  <circle cx="227" cy="172" r="6" fill="#1e293b"/>
  <circle cx="277" cy="172" r="6" fill="#1e293b"/>
  
  <!-- USB-C Fast Charger Module -->
  <rect x="95" y="240" width="210" height="60" rx="10" fill="#0f172a"/>
  <!-- USB-C Port -->
  <rect x="140" y="258" width="30" height="12" rx="6" fill="#334155" stroke="#64748b"/>
  <text x="140" y="287" font-size="9" fill="#38bdf8" font-family="Arial" font-weight="bold">Type-C PD</text>
  <!-- USB-A Port -->
  <rect x="220" y="256" width="35" height="15" rx="2" fill="#334155" stroke="#64748b"/>
  <rect x="225" y="260" width="25" height="4" fill="#f35e17"/>
  <text x="220" y="287" font-size="9" fill="#f35e17" font-family="Arial" font-weight="bold">QC 3.0</text>
  
  <!-- Brand logo mark -->
  <text x="200" y="325" font-size="11" fill="#94a3b8" font-family="Arial" font-weight="bold" text-anchor="middle">SOKET PLUS 13A</text>
</svg>
SVG,

    'switch.svg' => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 400" width="100%" height="100%">
  <rect width="400" height="400" fill="#f8fafc" rx="24"/>
  <!-- Frameless Designer Switch Plate -->
  <rect x="60" y="60" width="280" height="280" rx="16" fill="#ffffff" stroke="#cbd5e1" stroke-width="3"/>
  
  <!-- Dual Gang Rockers -->
  <!-- Rocker 1 -->
  <rect x="75" y="75" width="120" height="250" rx="10" fill="#f8fafc" stroke="#e2e8f0" stroke-width="2"/>
  <path d="M75 190 L195 190" stroke="#e2e8f0" stroke-width="2"/>
  <!-- Fluorescent soft glow bar -->
  <rect x="120" y="300" width="30" height="5" rx="2.5" fill="#22c55e"/>
  <circle cx="135" cy="302" r="8" fill="#22c55e" opacity="0.25"/>
  
  <!-- Rocker 2 -->
  <rect x="205" y="75" width="120" height="250" rx="10" fill="#f8fafc" stroke="#e2e8f0" stroke-width="2"/>
  <path d="M205 190 L325 190" stroke="#e2e8f0" stroke-width="2"/>
  <rect x="250" y="300" width="30" height="5" rx="2.5" fill="#22c55e"/>
  <circle cx="265" cy="302" r="8" fill="#22c55e" opacity="0.25"/>
  
  <!-- Sleek brand tag -->
  <text x="200" y="370" font-size="12" fill="#0047ba" font-family="Arial" font-weight="bold" text-anchor="middle">AVATARON 16AX 250V~</text>
</svg>
SVG,

    'cable.svg' => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 400" width="100%" height="100%">
  <rect width="400" height="400" fill="#f8fafc" rx="24"/>
  <!-- Cable Coil Graphic -->
  <ellipse cx="200" cy="200" rx="150" ry="100" fill="none" stroke="#f35e17" stroke-width="32"/>
  <ellipse cx="200" cy="190" rx="130" ry="85" fill="none" stroke="#ea580c" stroke-width="26"/>
  <ellipse cx="200" cy="180" rx="110" ry="70" fill="none" stroke="#c2410c" stroke-width="20"/>
  <!-- Packaging Core Wrap -->
  <circle cx="200" cy="190" r="55" fill="#0f172a"/>
  <circle cx="200" cy="190" r="45" fill="#1e293b" stroke="#f35e17" stroke-width="2"/>
  <text x="200" y="185" font-size="13" fill="#ffffff" font-family="Arial" font-weight="bold" text-anchor="middle">2.5 mm²</text>
  <text x="200" y="202" font-size="11" fill="#f35e17" font-family="Arial" font-weight="bold" text-anchor="middle">FR-LSH</text>
  <text x="200" y="217" font-size="9" fill="#94a3b8" font-family="Arial" text-anchor="middle">90 METERS</text>
  <!-- Copper Core Exposed Tip -->
  <path d="M330 150 Q360 130 350 100" stroke="#f35e17" stroke-width="16" fill="none" stroke-linecap="round"/>
  <path d="M350 100 L345 80" stroke="#d97706" stroke-width="10" fill="none" stroke-linecap="round"/>
  <circle cx="345" cy="80" r="6" fill="#f59e0b"/>
</svg>
SVG,

    'lighting.svg' => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 400" width="100%" height="100%">
  <rect width="400" height="400" fill="#f8fafc" rx="24"/>
  <!-- Industrial UFO Highbay -->
  <!-- Hanging Loop Hook -->
  <path d="M200 40 C180 40 180 80 200 80 C220 80 220 40 200 40" fill="none" stroke="#475569" stroke-width="8"/>
  <rect x="185" y="80" width="30" height="25" rx="4" fill="#334155"/>
  <!-- Cooling Heatsink Fins -->
  <polygon points="120,130 280,130 320,180 80,180" fill="#1e293b"/>
  <!-- Aluminum fin ridges -->
  <line x1="140" y1="130" x2="110" y2="180" stroke="#475569" stroke-width="3"/>
  <line x1="170" y1="130" x2="150" y2="180" stroke="#475569" stroke-width="3"/>
  <line x1="200" y1="130" x2="200" y2="180" stroke="#475569" stroke-width="3"/>
  <line x1="230" y1="130" x2="250" y2="180" stroke="#475569" stroke-width="3"/>
  <line x1="260" y1="130" x2="290" y2="180" stroke="#475569" stroke-width="3"/>
  
  <!-- Main Highbay Disc Housing -->
  <ellipse cx="200" cy="200" rx="140" ry="40" fill="#0f172a" stroke="#0047ba" stroke-width="4"/>
  <!-- Luminous Optical Lens -->
  <ellipse cx="200" cy="210" rx="110" ry="30" fill="#fef08a" opacity="0.9"/>
  <ellipse cx="200" cy="210" rx="80" ry="20" fill="#ffffff"/>
  
  <!-- Light Ray Flares -->
  <polygon points="120,240 280,240 370,360 30,360" fill="#fef08a" opacity="0.18"/>
  <text x="200" y="320" font-size="14" fill="#0047ba" font-family="Arial" font-weight="900" text-anchor="middle">150W • 19,500 LM</text>
  <text x="200" y="340" font-size="11" fill="#f35e17" font-family="Arial" font-weight="bold" text-anchor="middle">IP65 INDUSTRIAL</text>
</svg>
SVG,

    'smart.svg' => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 400" width="100%" height="100%">
  <rect width="400" height="400" fill="#f8fafc" rx="24"/>
  <!-- Obsidian Crystal Glass Panel -->
  <rect x="70" y="70" width="260" height="260" rx="20" fill="#090d16" stroke="#1e293b" stroke-width="4"/>
  <rect x="75" y="75" width="250" height="250" rx="16" fill="#0f172a"/>
  
  <!-- 4 Capacitive Glowing Touch Rings -->
  <!-- Ring 1 -->
  <circle cx="140" cy="140" r="30" fill="none" stroke="#0047ba" stroke-width="3"/>
  <circle cx="140" cy="140" r="20" fill="#0047ba" opacity="0.3"/>
  <circle cx="140" cy="140" r="6" fill="#38bdf8"/>
  
  <!-- Ring 2 -->
  <circle cx="260" cy="140" r="30" fill="none" stroke="#f35e17" stroke-width="3"/>
  <circle cx="260" cy="140" r="20" fill="#f35e17" opacity="0.3"/>
  <circle cx="260" cy="140" r="6" fill="#fb923c"/>
  
  <!-- Ring 3 -->
  <circle cx="140" cy="240" r="30" fill="none" stroke="#0047ba" stroke-width="3"/>
  <circle cx="140" cy="240" r="20" fill="#0047ba" opacity="0.3"/>
  <circle cx="140" cy="240" r="6" fill="#38bdf8"/>
  
  <!-- Ring 4 -->
  <circle cx="260" cy="240" r="30" fill="none" stroke="#0047ba" stroke-width="3"/>
  <circle cx="260" cy="240" r="20" fill="#0047ba" opacity="0.3"/>
  <circle cx="260" cy="240" r="6" fill="#38bdf8"/>
  
  <!-- Wi-Fi & Power Tag -->
  <path d="M190 95 Q200 85 210 95" stroke="#38bdf8" stroke-width="2" fill="none"/>
  <path d="M185 90 Q200 78 215 90" stroke="#38bdf8" stroke-width="2" fill="none"/>
  <circle cx="200" cy="100" r="2" fill="#38bdf8"/>
  <text x="200" y="315" font-size="11" fill="#94a3b8" font-family="Arial" font-weight="bold" text-anchor="middle">SOKET+ SMART IoT</text>
</svg>
SVG,

    'industrial.svg' => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 400" width="100%" height="100%">
  <rect width="400" height="400" fill="#f8fafc" rx="24"/>
  <!-- Contactor Body -->
  <rect x="90" y="70" width="220" height="260" rx="14" fill="#1e293b" stroke="#334155" stroke-width="3"/>
  <!-- Top Terminals (L1, L2, L3, NO) -->
  <rect x="110" y="55" width="35" height="30" rx="4" fill="#64748b"/>
  <rect x="160" y="55" width="35" height="30" rx="4" fill="#64748b"/>
  <rect x="210" y="55" width="35" height="30" rx="4" fill="#64748b"/>
  <rect x="260" y="55" width="30" height="30" rx="4" fill="#0047ba"/>
  <!-- Terminal screws -->
  <circle cx="127" cy="70" r="5" fill="#0f172a"/>
  <circle cx="177" cy="70" r="5" fill="#0f172a"/>
  <circle cx="227" cy="70" r="5" fill="#0f172a"/>
  <circle cx="275" cy="70" r="5" fill="#0f172a"/>
  
  <!-- Center Plunger & Nameplate -->
  <rect x="110" y="120" width="180" height="120" rx="8" fill="#0f172a" stroke="#475569"/>
  <!-- Mechanical trip window -->
  <rect x="175" y="135" width="50" height="30" rx="4" fill="#f35e17"/>
  <text x="200" y="155" font-size="12" fill="#ffffff" font-family="Arial" font-weight="bold" text-anchor="middle">25A</text>
  <text x="200" y="195" font-size="13" fill="#ffffff" font-family="Arial" font-weight="bold" text-anchor="middle">3RT2026</text>
  <text x="200" y="215" font-size="10" fill="#94a3b8" font-family="Arial" text-anchor="middle">11kW / 400V AC-3</text>
  
  <!-- Bottom Terminals -->
  <rect x="110" y="315" width="35" height="30" rx="4" fill="#64748b"/>
  <rect x="160" y="315" width="35" height="30" rx="4" fill="#64748b"/>
  <rect x="210" y="315" width="35" height="30" rx="4" fill="#64748b"/>
  <rect x="260" y="315" width="30" height="30" rx="4" fill="#0047ba"/>
  <circle cx="127" cy="330" r="5" fill="#0f172a"/>
  <circle cx="177" cy="330" r="5" fill="#0f172a"/>
  <circle cx="227" cy="330" r="5" fill="#0f172a"/>
  <circle cx="275" cy="330" r="5" fill="#0f172a"/>
</svg>
SVG,

    'tools.svg' => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 400" width="100%" height="100%">
  <rect width="400" height="400" fill="#f8fafc" rx="24"/>
  <!-- Yellow Rugged Digital Multimeter -->
  <rect x="100" y="50" width="200" height="300" rx="24" fill="#eab308" stroke="#ca8a04" stroke-width="4"/>
  <rect x="115" y="65" width="170" height="270" rx="18" fill="#1e293b"/>
  
  <!-- Digital Backlit Screen -->
  <rect x="130" y="80" width="140" height="70" rx="8" fill="#0284c7"/>
  <text x="140" y="105" font-size="11" fill="#e0f2fe" font-family="Courier, monospace">AUTO TRUE-RMS</text>
  <text x="240" y="138" font-size="28" fill="#ffffff" font-family="Courier, monospace" font-weight="bold" text-anchor="end">230.4</text>
  <text x="260" y="138" font-size="14" fill="#e0f2fe" font-family="Courier, monospace" font-weight="bold">V~</text>
  
  <!-- Rotary Selector Dial -->
  <circle cx="200" cy="210" r="45" fill="#0f172a" stroke="#64748b" stroke-width="3"/>
  <circle cx="200" cy="210" r="38" fill="#334155"/>
  <line x1="200" y1="210" x2="200" y2="175" stroke="#f35e17" stroke-width="5" stroke-linecap="round"/>
  
  <!-- Test Lead Banana Jacks -->
  <circle cx="150" cy="295" r="12" fill="#ef4444" stroke="#ffffff" stroke-width="2"/>
  <circle cx="150" cy="295" r="5" fill="#0f172a"/>
  <circle cx="200" cy="295" r="12" fill="#0f172a" stroke="#ffffff" stroke-width="2"/>
  <circle cx="200" cy="295" r="5" fill="#334155"/>
  <circle cx="250" cy="295" r="12" fill="#3b82f6" stroke="#ffffff" stroke-width="2"/>
  <circle cx="250" cy="295" r="5" fill="#0f172a"/>
  
  <text x="200" y="325" font-size="9" fill="#94a3b8" font-family="Arial" text-anchor="middle">CAT III 600V</text>
</svg>
SVG,
];

foreach ($productSVGs as $filename => $svgContent) {
    file_put_contents("$dirProducts/$filename", trim($svgContent));
}

// 2. Category & Brand fallback images
$brands = ['schneider', 'legrand', 'abb', 'siemens', 'philips', 'havells', 'superstar', 'chint'];
foreach ($brands as $b) {
    $name = strtoupper($b);
    $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 240 80" width="100%" height="100%">
  <rect width="240" height="80" rx="10" fill="#ffffff" stroke="#e2e8f0" stroke-width="2"/>
  <text x="120" y="47" font-family="Arial, sans-serif" font-size="18" font-weight="900" fill="#0047ba" text-anchor="middle" letter-spacing="1">$name</text>
</svg>
SVG;
    file_put_contents("$dirBrands/{$b}.png", trim($svg));
}

$categories = ['switches', 'protection', 'cables', 'lighting', 'smart', 'industrial', 'tools'];
foreach ($categories as $c) {
    $name = ucfirst($c);
    $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200" width="100%" height="100%">
  <rect width="200" height="200" rx="16" fill="#f1f5f9" stroke="#cbd5e1" stroke-width="2"/>
  <circle cx="100" cy="90" r="40" fill="#0047ba" opacity="0.1"/>
  <circle cx="100" cy="90" r="28" fill="#f35e17" opacity="0.15"/>
  <text x="100" y="155" font-family="Arial, sans-serif" font-size="13" font-weight="bold" fill="#0f172a" text-anchor="middle">$name</text>
</svg>
SVG;
    file_put_contents("$dirCategories/{$c}.png", trim($svg));
}

echo "Vector assets generated successfully.\n";
