<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PhoneShop — Bienvenida</title>
  <link rel="stylesheet" href="css/estilos.css">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

* { box-sizing: border-box; margin: 0; padding: 0; }

body { font-family: 'Inter', sans-serif; background: #1a0a12; min-height: 100vh; }

.page {
  display: flex;
  min-height: 100vh;
  background: #1a0a12;
  overflow: hidden;
  position: relative;
}

.bg-blur {
  position: absolute;
  width: 50vw; height: 50vw;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(214,51,132,0.18) 0%, transparent 70%);
  top: -15vw; right: -10vw;
  pointer-events: none;
}

.bg-blur2 {
  position: absolute;
  width: 35vw; height: 35vw;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(232,121,160,0.10) 0%, transparent 70%);
  bottom: -10vw; left: 15vw;
  pointer-events: none;
}

/* ── IZQUIERDA ── */
.left {
  flex: 1;
  padding: 5vh 5vw;
  display: flex;
  flex-direction: column;
  justify-content: center;
  z-index: 2;
  min-width: 0;
}

.tag {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: rgba(214,51,132,0.15);
  border: 1px solid rgba(214,51,132,0.3);
  color: #f9a8d4;
  font-size: clamp(10px, 1.2vw, 14px);
  font-weight: 600;
  padding: 6px 16px;
  border-radius: 20px;
  margin-bottom: clamp(16px, 2.5vh, 32px);
  width: fit-content;
}

.left h1 {
  font-size: clamp(28px, 5vw, 72px);
  font-weight: 800;
  color: #fff;
  line-height: 1.1;
  letter-spacing: -2px;
  margin-bottom: clamp(10px, 1.5vh, 20px);
}

.left h1 span { color: #e879a0; }

.left > p {
  font-size: clamp(12px, 1.3vw, 16px);
  color: rgba(255,255,255,0.45);
  line-height: 1.7;
  max-width: 480px;
  margin-bottom: clamp(24px, 4vh, 48px);
}

.btns { display: flex; gap: 12px; flex-wrap: wrap; }

.btn-main {
  background: #d63384;
  color: #fff;
  border: none;
  padding: clamp(10px, 1.5vh, 16px) clamp(20px, 2.5vw, 36px);
  border-radius: 10px;
  font-size: clamp(12px, 1.2vw, 15px);
  font-weight: 700;
  cursor: pointer;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  transition: 0.2s ease;
  font-family: 'Inter', sans-serif;
}

.btn-main:hover {
  background: #c02070;
  transform: translateY(-2px);
  box-shadow: 0 8px 24px rgba(214,51,132,0.35);
}

.btn-sec {
  background: rgba(255,255,255,0.06);
  color: rgba(255,255,255,0.7);
  border: 1px solid rgba(255,255,255,0.12);
  padding: clamp(10px, 1.5vh, 16px) clamp(20px, 2.5vw, 36px);
  border-radius: 10px;
  font-size: clamp(12px, 1.2vw, 15px);
  font-weight: 600;
  cursor: pointer;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  transition: 0.2s ease;
  font-family: 'Inter', sans-serif;
}

.btn-sec:hover { background: rgba(255,255,255,0.10); color: #fff; }

.stats-row {
  display: flex;
  gap: clamp(16px, 3vw, 40px);
  margin-top: clamp(24px, 5vh, 56px);
  padding-top: clamp(16px, 3vh, 32px);
  border-top: 1px solid rgba(255,255,255,0.08);
}

.st h3 {
  font-size: clamp(20px, 3vw, 32px);
  font-weight: 800;
  color: #fff;
  letter-spacing: -0.8px;
  margin: 0;
}

.st p {
  font-size: clamp(10px, 1vw, 13px);
  color: rgba(255,255,255,0.35);
  font-weight: 500;
  margin: 3px 0 0;
}

.st-div {
  width: 1px;
  background: rgba(255,255,255,0.08);
  align-self: stretch;
}

/* ── DERECHA ── */
.right {
  width: 42%;
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 2;
  position: relative;
  padding: 4vh 4vw;
  flex-shrink: 0;
}

.glow {
  position: absolute;
  width: 70%; height: 70%;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(214,51,132,0.15) 0%, transparent 70%);
  top: 50%; left: 50%;
  transform: translate(-50%, -50%);
  pointer-events: none;
}

.dot1, .dot2, .dot3 {
  position: absolute;
  border-radius: 50%;
}
.dot1 { width: 1vw; height: 1vw; min-width:6px; min-height:6px; top: 15%; left: 8%; background: rgba(214,51,132,0.5); }
.dot2 { width: .7vw; height: .7vw; min-width:5px; min-height:5px; bottom: 18%; right: 10%; background: rgba(214,51,132,0.5); }
.dot3 { width: 1.2vw; height: 1.2vw; min-width:8px; min-height:8px; top: 45%; right: 6%; background: rgba(249,168,212,0.4); }

/* ── TELÉFONO ── */
.phone {
  width: clamp(160px, 18vw, 280px);
  height: clamp(320px, 36vw, 560px);
  background: linear-gradient(160deg, #2d1020, #1a0a12);
  border-radius: clamp(24px, 3.5vw, 44px);
  border: 2px solid rgba(214,51,132,0.3);
  position: relative;
  overflow: hidden;
  box-shadow:
    0 0 80px rgba(214,51,132,0.2),
    0 30px 60px rgba(0,0,0,0.6),
    inset 0 1px 0 rgba(255,255,255,0.05);
}

.phone-notch {
  width: 30%; height: clamp(6px, 1vw, 12px);
  background: #1a0a12;
  border-radius: 5px;
  position: absolute;
  top: 4%; left: 50%;
  transform: translateX(-50%);
  z-index: 2;
}

.phone-screen {
  position: absolute;
  inset: 0;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: clamp(6px, 1vh, 12px);
  padding: clamp(20px, 3vh, 40px) clamp(12px, 1.5vw, 24px);
}

.phone-icon {
  font-size: clamp(28px, 4vw, 56px);
  filter: drop-shadow(0 0 16px rgba(214,51,132,0.7));
}

.phone-title {
  color: #fff;
  font-size: clamp(11px, 1.3vw, 17px);
  font-weight: 800;
  text-align: center;
}

.phone-sub {
  color: rgba(255,255,255,0.35);
  font-size: clamp(8px, 0.9vw, 13px);
  text-align: center;
}

.phone-bar {
  width: 60%;
  height: 3px;
  background: linear-gradient(90deg, #e879a0, #d63384);
  border-radius: 2px;
  margin: 2px 0 4px;
}

.phone-items {
  display: flex;
  flex-direction: column;
  gap: clamp(4px, 0.8vh, 8px);
  width: 100%;
}

.pi {
  background: rgba(214,51,132,0.10);
  border: 1px solid rgba(214,51,132,0.20);
  border-radius: 8px;
  padding: clamp(4px, 0.8vh, 9px) clamp(6px, 0.8vw, 12px);
  display: flex;
  align-items: center;
  gap: 8px;
}

.pi-dot {
  width: clamp(5px, 0.6vw, 8px);
  height: clamp(5px, 0.6vw, 8px);
  border-radius: 50%;
  background: #e879a0;
  flex-shrink: 0;
}

.pi-text {
  font-size: clamp(8px, 0.9vw, 12px);
  color: rgba(255,255,255,0.5);
  font-weight: 500;
}

/* ── RESPONSIVE MÓVIL ── */
@media (max-width: 700px) {
  .page { flex-direction: column; }
  .right { width: 100%; height: 40vh; padding: 2vh; }
  .left { padding: 4vh 6vw; }
  .phone {
    width: clamp(120px, 35vw, 180px);
    height: clamp(240px, 70vw, 360px);
  }
  .stats-row { gap: 20px; }
}
  </style>
</head>
<body>
<div class="page">
  <div class="bg-blur"></div>
  <div class="bg-blur2"></div>

  <!-- IZQUIERDA -->
  <div class="left">
    <div class="tag">✦ Sistema de Gestión</div>
    <h1>Tienda de<br><span>Teléfonos</span></h1>
    <p>Gestiona marcas, modelos, inventario y ventas desde un solo lugar. Rápido, sencillo y elegante.</p>
    <div class="btns">
      <a href="index.php" class="btn-main">Ingresar al Sistema →</a>
      
    </div>
    <div class="stats-row">
      <div class="st"><h3>7</h3><p>Módulos</p></div>
      <div class="st-div"></div>
      <div class="st"><h3>∞</h3><p>Registros</p></div>
      <div class="st-div"></div>
      <div class="st"><h3>100%</h3><p>Tuyo</p></div>
    </div>
  </div>

  <!-- DERECHA — TELÉFONO -->
  <div class="right">
    <div class="glow"></div>
    <div class="dot1"></div>
    <div class="dot2"></div>
    <div class="dot3"></div>
    <div class="phone">
      <div class="phone-notch"></div>
      <div class="phone-screen">
        <div class="phone-icon">📱</div>
        <div class="phone-title">Tienda de Teléfonos</div>
        <div class="phone-sub">Panel de Control</div>
        <div class="phone-bar"></div>
        <div class="phone-items">
          <div class="pi"><div class="pi-dot"></div><div class="pi-text">Marcas registradas</div></div>
          <div class="pi"><div class="pi-dot"></div><div class="pi-text">Control de ventas</div></div>
          <div class="pi"><div class="pi-dot"></div><div class="pi-text">Gestión de modelos</div></div>
          <div class="pi"><div class="pi-dot"></div><div class="pi-text">Inventario completo</div></div>
        </div>
      </div>
    </div>
  </div>

</div>
</body>
</html>