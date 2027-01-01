<?php
// ============================================
//  Романтическая открытка для Насти 💖
//  Работает на чистом PHP + SVG + JS
// ============================================

$name = "Настя"; // ← поменяй если нужно
$message = "Я люблю тебя, $name";
$subtitle = "С 1 января, моя родная ✨";

// Генерируем точки сердечка (параметрическое уравнение)
$heartPoints = [];
$scale = 12;
$cx = 400;
$cy = 260;
for ($t = 0; $t <= 2 * M_PI; $t += 0.05) {
    $x = 16 * pow(sin($t), 3);
    $y = 13 * cos($t) - 5 * cos(2*$t) - 2 * cos(3*$t) - cos(4*$t);
    $heartPoints[] = [
        'x' => $cx + $x * $scale,
        'y' => $cy - $y * $scale
    ];
}

// Случайные звёзды на фоне
$stars = [];
for ($i = 0; $i < 80; $i++) {
    $stars[] = [
        'x' => rand(0, 800),
        'y' => rand(0, 600),
        'r' => rand(1, 3),
        'd' => rand(0, 30) / 10
    ];
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>Для тебя, <?= htmlspecialchars($name) ?> 💖</title>
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
        background: radial-gradient(circle at 50% 50%, #1a0033 0%, #000 100%);
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        font-family: 'Segoe UI', sans-serif;
        overflow: hidden;
        position: relative;
    }
    .container {
        position: relative;
        width: 800px;
        height: 600px;
        max-width: 100vw;
        max-height: 100vh;
    }
    svg { width: 100%; height: 100%; }
    .heart-path {
        fill: none;
        stroke: url(#grad);
        stroke-width: 4;
        stroke-linecap: round;
        stroke-linejoin: round;
        filter: drop-shadow(0 0 8px #ff0066);
    }
    .heart-fill {
        fill: url(#grad);
        opacity: 0;
        animation: fillIn 2s ease 4s forwards;
    }
    @keyframes fillIn {
        to { opacity: 0.25; }
    }
    .title {
        position: absolute;
        top: 55%;
        left: 50%;
        transform: translate(-50%, -50%) scale(0);
        color: #fff;
        font-size: 42px;
        font-weight: bold;
        text-shadow: 0 0 20px #ff0066, 0 0 40px #ff0066;
        white-space: nowrap;
        animation: popIn 1.2s cubic-bezier(0.68, -0.55, 0.27, 1.55) 5s forwards;
        text-align: center;
    }
    .subtitle {
        position: absolute;
        top: 73%;
        left: 50%;
        transform: translateX(-50%);
        color: #ff99cc;
        font-size: 20px;
        opacity: 0;
        animation: fadeIn 1.5s ease 6.5s forwards;
        white-space: nowrap;
    }
    @keyframes popIn {
        0%   { transform: translate(-50%, -50%) scale(0) rotate(-20deg); }
        70%  { transform: translate(-50%, -50%) scale(1.2) rotate(5deg); }
        100% { transform: translate(-50%, -50%) scale(1) rotate(0deg); }
    }
    @keyframes fadeIn {
        to { opacity: 1; }
    }
    .star { animation: twinkle 2s infinite ease-in-out; }
    @keyframes twinkle {
        0%, 100% { opacity: 0.2; }
        50% { opacity: 1; }
    }
    .heart-particle {
        position: absolute;
        font-size: 22px;
        animation: floatUp linear forwards;
        pointer-events: none;
        filter: drop-shadow(0 0 6px #ff0066);
    }
    @keyframes floatUp {
        0%   { transform: translateY(0) scale(0.6) rotate(0deg); opacity: 1; }
        100% { transform: translateY(-120vh) scale(1.4) rotate(360deg); opacity: 0; }
    }
</style>
</head>
<body>
<div class="container">
    <svg viewBox="0 0 800 600" preserveAspectRatio="xMidYMid meet">
        <defs>
            <linearGradient id="grad" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#ff0066"/>
                <stop offset="50%" stop-color="#ff66b3"/>
                <stop offset="100%" stop-color="#ffcc00"/>
            </linearGradient>
            <radialGradient id="bgGlow">
                <stop offset="0%" stop-color="#330022" stop-opacity="0.6"/>
                <stop offset="100%" stop-color="#000" stop-opacity="0"/>
            </radialGradient>
        </defs>

        <!-- Фон-звёзды -->
        <?php foreach ($stars as $s): ?>
            <circle class="star" cx="<?= $s['x'] ?>" cy="<?= $s['y'] ?>"
                    r="<?= $s['r'] ?>" fill="#fff"
                    style="animation-delay: <?= $s['d'] ?>s; animation-duration: <?= rand(15, 35) / 10 ?>s"/>
        <?php endforeach; ?>

        <!-- Точки сердечка (SVG polyline, рисуем через JS) -->
        <polyline id="heartLine" class="heart-path" points=""
                  stroke-dasharray="10000" stroke-dashoffset="10000"/>
        <polygon id="heartFill" class="heart-fill"
                 points="<?= implode(' ', array_map(fn($p) => $p['x'].','.$p['y'], $heartPoints)) ?>"/>
    </svg>

    <div class="title"><?= htmlspecialchars($message) ?></div>
    <div class="subtitle"><?= htmlspecialchars($subtitle) ?></div>
</div>

<script>
// Точки сердечка из PHP
const points = <?= json_encode($heartPoints) ?>;

// Строим polyline
const line = document.getElementById('heartLine');
line.setAttribute('points', points.map(p => `${p.x},${p.y}`).join(' '));

// Анимация прорисовки (по мере пролёта "пера")
const totalLen = line.getTotalLength();
line.style.strokeDasharray = totalLen;
line.style.strokeDashoffset = totalLen;

// "Перо", которое ведёт линию
const pen = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
pen.setAttribute('r', '7');
pen.setAttribute('fill', '#fff');
pen.setAttribute('filter', 'drop-shadow(0 0 10px #ff0066)');
line.parentNode.appendChild(pen);

let startTime = null;
const duration = 4000; // 4 секунды на прорисовку

function animateHeart(ts) {
    if (!startTime) startTime = ts;
    const progress = Math.min((ts - startTime) / duration, 1);
    const currentLen = totalLen * progress;

    line.style.strokeDashoffset = totalLen - currentLen;

    const pt = line.getPointAtLength(currentLen);
    pen.setAttribute('cx', pt.x);
    pen.setAttribute('cy', pt.y);

    if (progress < 1) {
        requestAnimationFrame(animateHeart);
    } else {
        pen.remove();
        startRain();
    }
}
requestAnimationFrame(animateHeart);

// Летящие сердечки после отрисовки
function startRain() {
    const emojis = ['💖','💕','❤️','💗','💘','✨','🌹'];
    setInterval(() => {
        const h = document.createElement('div');
        h.className = 'heart-particle';
        h.textContent = emojis[Math.floor(Math.random() * emojis.length)];
        h.style.left = Math.random() * 100 + 'vw';
        h.style.bottom = '-40px';
        h.style.animationDuration = (4 + Math.random() * 4) + 's';
        document.body.appendChild(h);
        setTimeout(() => h.remove(), 9000);
    }, 350);
}
</script>
</body>
</html>