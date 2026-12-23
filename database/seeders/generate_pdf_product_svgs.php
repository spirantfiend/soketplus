<?php

$dirProducts = __DIR__ . '/../../public/images/products';
@mkdir($dirProducts, 0777, true);

$newSVGs = [
    // 1. Spirit Piano Switch (Green)
    'spirit-piano-green.svg' => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 400" width="100%" height="100%">
  <rect width="400" height="400" fill="#f8fafc" rx="24"/>
  <!-- Bezel Frame -->
  <rect x="70" y="70" width="260" height="260" rx="18" fill="#ffffff" stroke="#cbd5e1" stroke-width="3"/>
  <!-- Piano Rocker -->
  <rect x="100" y="100" width="200" height="200" rx="12" fill="#f1f5f9" stroke="#94a3b8" stroke-width="2"/>
  <rect x="110" y="110" width="180" height="90" rx="8" fill="#ffffff"/>
  <!-- Spirit Green Accent Indicator Bar -->
  <rect x="140" y="185" width="120" height="14" rx="7" fill="#10b981"/>
  <circle cx="200" cy="192" r="4" fill="#ffffff"/>
  <!-- Switch Rocker Bevel -->
  <path d="M100 200 L300 200" stroke="#cbd5e1" stroke-width="3"/>
  <rect x="110" y="210" width="180" height="80" rx="8" fill="#e2e8f0"/>
  <text x="200" y="260" font-size="12" fill="#0f172a" font-family="Arial" font-weight="bold" text-anchor="middle">SPIRIT PIANO</text>
  <text x="200" y="360" font-size="11" fill="#0047ba" font-family="Arial" font-weight="bold" text-anchor="middle">SOKET PLUS • 10AX 250V~</text>
</svg>
SVG,

    // 2. Spirit Piano Switch (Grey)
    'spirit-piano-grey.svg' => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 400" width="100%" height="100%">
  <rect width="400" height="400" fill="#f8fafc" rx="24"/>
  <!-- Bezel Frame Metallic Grey -->
  <rect x="70" y="70" width="260" height="260" rx="18" fill="#334155" stroke="#1e293b" stroke-width="3"/>
  <!-- Piano Rocker Grey -->
  <rect x="100" y="100" width="200" height="200" rx="12" fill="#475569" stroke="#64748b" stroke-width="2"/>
  <rect x="110" y="110" width="180" height="90" rx="8" fill="#334155"/>
  <!-- Indicator Bar -->
  <rect x="150" y="188" width="100" height="10" rx="5" fill="#f35e17"/>
  <path d="M100 200 L300 200" stroke="#1e293b" stroke-width="3"/>
  <rect x="110" y="210" width="180" height="80" rx="8" fill="#1e293b"/>
  <text x="200" y="260" font-size="12" fill="#f8fafc" font-family="Arial" font-weight="bold" text-anchor="middle">SPIRIT GREY</text>
  <text x="200" y="360" font-size="11" fill="#0047ba" font-family="Arial" font-weight="bold" text-anchor="middle">SOKET PLUS • 10AX 250V~</text>
</svg>
SVG,

    // 3. Round Batten Holder / Big Holder
    'holder.svg' => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 400" width="100%" height="100%">
  <rect width="400" height="400" fill="#f8fafc" rx="24"/>
  <!-- Outer Flange Base -->
  <circle cx="200" cy="200" r="140" fill="#ffffff" stroke="#cbd5e1" stroke-width="4"/>
  <circle cx="200" cy="200" r="125" fill="#f8fafc" stroke="#e2e8f0" stroke-width="2"/>
  <!-- Mounting Screw Holes -->
  <circle cx="95" cy="200" r="8" fill="#94a3b8"/>
  <circle cx="305" cy="200" r="8" fill="#94a3b8"/>
  <!-- Central Threaded Collar E27/B22 -->
  <circle cx="200" cy="200" r="80" fill="#ffffff" stroke="#94a3b8" stroke-width="3"/>
  <circle cx="200" cy="200" r="65" fill="#1e293b"/>
  <!-- Brass Terminal Contacts Inside -->
  <circle cx="200" cy="200" r="45" fill="#0f172a" stroke="#d97706" stroke-width="4"/>
  <circle cx="185" cy="200" r="6" fill="#f59e0b"/>
  <circle cx="215" cy="200" r="6" fill="#f59e0b"/>
  <!-- Brand marking -->
  <text x="200" y="360" font-size="12" fill="#0047ba" font-family="Arial" font-weight="bold" text-anchor="middle">BATTEN HOLDER • E27 / B22</text>
</svg>
SVG,

    // 4. Square Holder (with decorative ring)
    'square-holder.svg' => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 400" width="100%" height="100%">
  <rect width="400" height="400" fill="#f8fafc" rx="24"/>
  <!-- Square Base with Golden/Orange Decorative Ring -->
  <rect x="70" y="70" width="260" height="260" rx="20" fill="#ffffff" stroke="#cbd5e1" stroke-width="3"/>
  <!-- Gold Ring -->
  <circle cx="200" cy="200" r="105" fill="none" stroke="#f59e0b" stroke-width="6"/>
  <circle cx="200" cy="200" r="85" fill="#f8fafc" stroke="#94a3b8" stroke-width="3"/>
  <!-- Socket Cavity -->
  <circle cx="200" cy="200" r="60" fill="#1e293b"/>
  <circle cx="185" cy="200" r="6" fill="#f59e0b"/>
  <circle cx="215" cy="200" r="6" fill="#f59e0b"/>
  <text x="200" y="360" font-size="12" fill="#0047ba" font-family="Arial" font-weight="bold" text-anchor="middle">SQUARE HOLDER 2-IN-1</text>
</svg>
SVG,

    // 5. Ceiling Rose
    'ceiling-rose.svg' => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 400" width="100%" height="100%">
  <rect width="400" height="400" fill="#f8fafc" rx="24"/>
  <circle cx="200" cy="200" r="140" fill="#ffffff" stroke="#cbd5e1" stroke-width="4"/>
  <circle cx="200" cy="200" r="110" fill="#f8fafc" stroke="#e2e8f0" stroke-width="2"/>
  <circle cx="200" cy="200" r="60" fill="#ffffff" stroke="#94a3b8" stroke-width="3"/>
  <!-- Central Cord Hole -->
  <circle cx="200" cy="200" r="20" fill="#334155"/>
  <!-- Screw points -->
  <circle cx="120" cy="200" r="6" fill="#94a3b8"/>
  <circle cx="280" cy="200" r="6" fill="#94a3b8"/>
  <text x="200" y="360" font-size="12" fill="#0047ba" font-family="Arial" font-weight="bold" text-anchor="middle">CEILING ROSE 3-TERMINAL</text>
</svg>
SVG,

    // 6. Extension Socket (Multi-Bit)
    'extension-socket.svg' => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 400" width="100%" height="100%">
  <rect width="400" height="400" fill="#f8fafc" rx="24"/>
  <!-- Power Cord on Top Left -->
  <path d="M70 40 Q70 120 100 140" stroke="#f35e17" stroke-width="12" fill="none" stroke-linecap="round"/>
  <!-- Extension Power Strip Body (Horizontal Bar) -->
  <rect x="60" y="140" width="280" height="140" rx="20" fill="#ffffff" stroke="#cbd5e1" stroke-width="3"/>
  
  <!-- Master Neon Power Switch -->
  <rect x="80" y="165" width="35" height="50" rx="6" fill="#f8fafc" stroke="#f35e17" stroke-width="2"/>
  <circle cx="97" cy="185" r="5" fill="#f35e17"/>
  
  <!-- Socket Sockets Multi-gang -->
  <g transform="translate(130, 160)">
    <!-- Socket 1 -->
    <rect x="0" y="5" width="40" height="55" rx="6" fill="#f1f5f9" stroke="#94a3b8"/>
    <circle cx="20" cy="25" r="4" fill="#334155"/>
    <rect x="12" y="38" width="6" height="10" fill="#334155"/>
    <rect x="22" y="38" width="6" height="10" fill="#334155"/>
    <!-- Socket 2 -->
    <rect x="50" y="5" width="40" height="55" rx="6" fill="#f1f5f9" stroke="#94a3b8"/>
    <circle cx="70" cy="25" r="4" fill="#334155"/>
    <rect x="62" y="38" width="6" height="10" fill="#334155"/>
    <rect x="72" y="38" width="6" height="10" fill="#334155"/>
    <!-- Socket 3 -->
    <rect x="100" y="5" width="40" height="55" rx="6" fill="#f1f5f9" stroke="#94a3b8"/>
    <circle cx="120" cy="25" r="4" fill="#334155"/>
    <rect x="112" y="38" width="6" height="10" fill="#334155"/>
    <rect x="122" y="38" width="6" height="10" fill="#334155"/>
    <!-- Socket 4 -->
    <rect x="150" y="5" width="40" height="55" rx="6" fill="#f1f5f9" stroke="#94a3b8"/>
    <circle cx="170" cy="25" r="4" fill="#334155"/>
    <rect x="162" y="38" width="6" height="10" fill="#334155"/>
    <rect x="172" y="38" width="6" height="10" fill="#334155"/>
  </g>
  <text x="200" y="260" font-size="10" fill="#64748b" font-family="Arial" font-weight="bold" text-anchor="middle">SOKET PLUS MULTI-BITS 3M/5M</text>
  <text x="200" y="350" font-size="12" fill="#0047ba" font-family="Arial" font-weight="bold" text-anchor="middle">HEAVY EXTENSION SOCKET</text>
</svg>
SVG,

    // 7. Mounting Box (Surface & Conceal)
    'mounting-box.svg' => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 400" width="100%" height="100%">
  <rect width="400" height="400" fill="#f8fafc" rx="24"/>
  <!-- Gang Box Enclosure -->
  <rect x="90" y="90" width="220" height="220" rx="16" fill="#f1f5f9" stroke="#64748b" stroke-width="4"/>
  <rect x="105" y="105" width="190" height="190" rx="10" fill="#e2e8f0"/>
  <!-- Knockout Holes -->
  <circle cx="200" cy="140" r="22" fill="#cbd5e1" stroke="#94a3b8" stroke-dasharray="4 2"/>
  <circle cx="200" cy="200" r="22" fill="#cbd5e1" stroke="#94a3b8" stroke-dasharray="4 2"/>
  <circle cx="200" cy="260" r="22" fill="#cbd5e1" stroke="#94a3b8" stroke-dasharray="4 2"/>
  <!-- Screw Lugs -->
  <rect x="95" y="190" width="18" height="20" rx="3" fill="#cbd5e1"/>
  <circle cx="104" cy="200" r="4" fill="#334155"/>
  <rect x="287" y="190" width="18" height="20" rx="3" fill="#cbd5e1"/>
  <circle cx="296" cy="200" r="4" fill="#334155"/>
  <text x="200" y="360" font-size="12" fill="#0047ba" font-family="Arial" font-weight="bold" text-anchor="middle">SURFACE & CONCEAL BOX</text>
</svg>
SVG,

    // 8. Combination Socket (Metal & Plastic)
    'combination-socket.svg' => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 400" width="100%" height="100%">
  <rect width="400" height="400" fill="#f8fafc" rx="24"/>
  <!-- Heavy Combination Box Faceplate -->
  <rect x="80" y="70" width="240" height="260" rx="16" fill="#ffffff" stroke="#cbd5e1" stroke-width="3"/>
  <!-- Top Switch -->
  <rect x="140" y="95" width="120" height="60" rx="8" fill="#f8fafc" stroke="#94a3b8" stroke-width="2"/>
  <circle cx="160" cy="125" r="5" fill="#f35e17"/>
  <!-- Multi-Pin Combination Aperture -->
  <rect x="120" y="175" width="160" height="120" rx="10" fill="#f1f5f9" stroke="#94a3b8" stroke-width="2"/>
  <circle cx="200" cy="205" r="7" fill="#334155"/>
  <rect x="160" y="235" width="22" height="10" fill="#334155"/>
  <rect x="218" y="235" width="22" height="10" fill="#334155"/>
  <circle cx="171" cy="265" r="5" fill="#334155"/>
  <circle cx="229" cy="265" r="5" fill="#334155"/>
  <text x="200" y="360" font-size="12" fill="#0047ba" font-family="Arial" font-weight="bold" text-anchor="middle">5-PIN / 8-PIN COMBINATION</text>
</svg>
SVG,

    // 9. Power Plug (2-pin / 3-pin)
    'power-plug.svg' => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 400" width="100%" height="100%">
  <rect width="400" height="400" fill="#f8fafc" rx="24"/>
  <!-- Plug Body -->
  <path d="M130 180 L270 180 L250 300 L150 300 Z" fill="#ffffff" stroke="#cbd5e1" stroke-width="4"/>
  <rect x="165" y="300" width="70" height="35" rx="6" fill="#334155"/>
  <!-- 3 Brass Solid Prongs -->
  <rect x="190" y="70" width="20" height="60" rx="4" fill="#d97706"/>
  <rect x="140" y="130" width="16" height="50" rx="4" fill="#d97706"/>
  <rect x="244" y="130" width="16" height="50" rx="4" fill="#d97706"/>
  <text x="200" y="240" font-size="14" fill="#0f172a" font-family="Arial" font-weight="bold" text-anchor="middle">13A 250V~</text>
  <text x="200" y="365" font-size="12" fill="#0047ba" font-family="Arial" font-weight="bold" text-anchor="middle">FUSED SAFETY PLUG</text>
</svg>
SVG,

    // 10. LED Bulb
    'led-bulb.svg' => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 400" width="100%" height="100%">
  <rect width="400" height="400" fill="#f8fafc" rx="24"/>
  <!-- Bulb Glass Dome -->
  <path d="M130 160 C130 110, 270 110, 270 160 C270 190, 240 220, 235 245 L165 245 C160 220, 130 190, 130 160 Z" fill="#ffffff" stroke="#cbd5e1" stroke-width="4"/>
  <circle cx="200" cy="150" r="50" fill="#fef08a" opacity="0.3"/>
  <!-- Aluminum Body Collar -->
  <rect x="165" y="245" width="70" height="40" rx="4" fill="#e2e8f0" stroke="#94a3b8" stroke-width="2"/>
  <line x1="165" y1="260" x2="235" y2="260" stroke="#cbd5e1" stroke-width="2"/>
  <line x1="165" y1="272" x2="235" y2="272" stroke="#cbd5e1" stroke-width="2"/>
  <!-- Screw Cap (E27) / Pin Base (B22) -->
  <rect x="175" y="285" width="50" height="35" rx="3" fill="#64748b"/>
  <rect x="185" y="320" width="30" height="10" rx="2" fill="#334155"/>
  <text x="200" y="200" font-size="14" fill="#0047ba" font-family="Arial" font-weight="black" text-anchor="middle">TREND LED</text>
  <text x="200" y="365" font-size="12" fill="#f35e17" font-family="Arial" font-weight="bold" text-anchor="middle">E27 / B22 ENERGY SAVER</text>
</svg>
SVG,

    // 11. Emergency LED Bulb
    'emergency-bulb.svg' => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 400" width="100%" height="100%">
  <rect width="400" height="400" fill="#f8fafc" rx="24"/>
  <path d="M130 160 C130 110, 270 110, 270 160 C270 190, 240 220, 235 245 L165 245 C160 220, 130 190, 130 160 Z" fill="#ffffff" stroke="#10b981" stroke-width="4"/>
  <circle cx="200" cy="150" r="50" fill="#a7f3d0" opacity="0.4"/>
  <!-- Battery Backup Indicator Badge -->
  <circle cx="200" cy="150" r="16" fill="#10b981"/>
  <path d="M196 142 L196 158 M204 142 L204 158 M192 150 L208 150" stroke="#ffffff" stroke-width="2"/>
  <rect x="165" y="245" width="70" height="40" rx="4" fill="#e2e8f0" stroke="#94a3b8" stroke-width="2"/>
  <rect x="175" y="285" width="50" height="35" rx="3" fill="#64748b"/>
  <rect x="185" y="320" width="30" height="10" rx="2" fill="#334155"/>
  <text x="200" y="225" font-size="12" fill="#10b981" font-family="Arial" font-weight="black" text-anchor="middle">EMERGENCY 4HR</text>
  <text x="200" y="365" font-size="12" fill="#0047ba" font-family="Arial" font-weight="bold" text-anchor="middle">RECHARGEABLE 12W</text>
</svg>
SVG,

    // 12. Harmony Modular Switch (White Frameless)
    'harmony-switch.svg' => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 400" width="100%" height="100%">
  <rect width="400" height="400" fill="#f8fafc" rx="24"/>
  <!-- Frameless Designer Plate -->
  <rect x="65" y="65" width="270" height="270" rx="20" fill="#ffffff" stroke="#cbd5e1" stroke-width="3"/>
  <!-- Gang Rocker Plate -->
  <rect x="85" y="85" width="230" height="230" rx="14" fill="#f8fafc" stroke="#e2e8f0" stroke-width="2"/>
  <!-- Subtle tactile rocker ridge -->
  <path d="M85 200 L315 200" stroke="#cbd5e1" stroke-width="2"/>
  <!-- LED Locator Line -->
  <rect x="175" y="290" width="50" height="5" rx="2.5" fill="#38bdf8"/>
  <circle cx="200" cy="292" r="8" fill="#38bdf8" opacity="0.3"/>
  <text x="200" y="150" font-size="13" fill="#0f172a" font-family="Arial" font-weight="bold" text-anchor="middle">HARMONY</text>
  <text x="200" y="365" font-size="12" fill="#0047ba" font-family="Arial" font-weight="bold" text-anchor="middle">MODULAR ARCHITECTURAL GANG</text>
</svg>
SVG,

    // 13. Harmony Socket with Switch
    'harmony-socket.svg' => <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 400" width="100%" height="100%">
  <rect width="400" height="400" fill="#f8fafc" rx="24"/>
  <rect x="65" y="65" width="270" height="270" rx="20" fill="#ffffff" stroke="#cbd5e1" stroke-width="3"/>
  <!-- Left Switch -->
  <rect x="90" y="110" width="80" height="100" rx="10" fill="#f8fafc" stroke="#94a3b8" stroke-width="2"/>
  <circle cx="130" cy="130" r="5" fill="#f35e17"/>
  <!-- Right Universal Socket -->
  <rect x="185" y="100" width="130" height="120" rx="12" fill="#f1f5f9" stroke="#94a3b8" stroke-width="2"/>
  <rect x="238" y="115" width="16" height="26" rx="3" fill="#334155"/>
  <rect x="205" y="160" width="25" height="14" rx="3" fill="#334155"/>
  <rect x="260" y="160" width="25" height="14" rx="3" fill="#334155"/>
  <circle cx="217" cy="167" r="6" fill="#1e293b"/>
  <circle cx="272" cy="167" r="6" fill="#1e293b"/>
  <text x="200" y="270" font-size="12" fill="#0f172a" font-family="Arial" font-weight="bold" text-anchor="middle">HARMONY SWITCHED SOCKET</text>
  <text x="200" y="365" font-size="12" fill="#0047ba" font-family="Arial" font-weight="bold" text-anchor="middle">13A / 16A MULTI-PIN</text>
</svg>
SVG,
];

foreach ($newSVGs as $filename => $svgContent) {
    file_put_contents("$dirProducts/$filename", trim($svgContent));
}

echo "Created " . count($newSVGs) . " specialized product SVGs.\n";
