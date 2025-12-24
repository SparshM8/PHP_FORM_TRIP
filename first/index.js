document.addEventListener('DOMContentLoaded', function () {
  var form = document.getElementById('tripForm');
  var errorDiv = document.getElementById('formError');

  function showFieldError(id, msg) {
    var el = document.getElementById(id);
    if (el) el.textContent = msg;
  }

  function clearFieldErrors() {
    var els = document.querySelectorAll('.fieldError');
    els.forEach(function (el) { el.textContent = ''; });
  }

  if (form) {
    form.addEventListener('submit', function (e) {
      clearFieldErrors();
      if (errorDiv) { errorDiv.style.display = 'none'; errorDiv.textContent = ''; }

      var name = form.name.value.trim();
      var email = form.email.value.trim();
      var age = form.age.value.trim();

      if (name === '') {
        e.preventDefault(); showFieldError('nameError', 'Please enter your name.'); document.getElementById('name').focus(); return;
      }
      if (email === '' || !/^\S+@\S+\.\S+$/.test(email)) {
        e.preventDefault(); showFieldError('emailError', 'Please enter a valid email address.'); document.getElementById('email').focus(); return;
      }
      if (age !== '' && !/^\d+$/.test(age)) {
        e.preventDefault(); showFieldError('ageError', 'Age must be a whole number.'); document.getElementById('age').focus(); return;
      }

      // let submission proceed
    });

    var inputs = form.querySelectorAll('input, textarea');
    inputs.forEach(function (el) {
      el.addEventListener('input', function () {
        var err = document.getElementById(el.id + 'Error');
        if (err) err.textContent = '';
        if (errorDiv) { errorDiv.textContent = ''; errorDiv.style.display = 'none'; }
      });
    });
  }

  // ===== Success animation + confetti (respects prefers-reduced-motion and user toggle) =====
  function prefersReducedMotion(){
    try { return window.matchMedia('(prefers-reduced-motion: reduce)').matches; } catch (e) { return false; }
  }

  function renderConfetti(duration){
    if (prefersReducedMotion()) return;
    if (localStorage.getItem('disable_confetti') === '1') return;

    var canvas = document.createElement('canvas');
    canvas.className = 'confetti-canvas';
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
    document.body.appendChild(canvas);
    var ctx = canvas.getContext('2d');

    var pieces = [];
    var colors = ['#6C63FF','#06B6D4','#F59E0B','#F97316','#10B981'];
    var count = Math.max(40, Math.floor((window.innerWidth * window.innerHeight) / 50000));

    for (var i=0;i<count;i++){
      pieces.push({
        x: Math.random()*canvas.width,
        y: Math.random()*canvas.height - canvas.height,
        w: Math.random()*8+6,
        h: Math.random()*6+6,
        vx: (Math.random()-0.5)*2,
        vy: Math.random()*3+2,
        rot: Math.random()*360,
        color: colors[Math.floor(Math.random()*colors.length)],
        tilt: Math.random()*0.5
      });
    }

    var start = null;
    function step(ts){
      if (!start) start = ts;
      var t = ts-start;
      ctx.clearRect(0,0,canvas.width,canvas.height);
      for (var i=0;i<pieces.length;i++){
        var p = pieces[i];
        p.x += p.vx; p.y += p.vy; p.rot += p.vx*2;
        ctx.save();
        ctx.translate(p.x, p.y);
        ctx.rotate(p.rot * Math.PI/180);
        ctx.fillStyle = p.color;
        ctx.fillRect(-p.w/2, -p.h/2 + Math.sin((t/1000)+i)*p.tilt, p.w, p.h);
        ctx.restore();
      }
      if (t < duration) requestAnimationFrame(step);
      else { document.body.removeChild(canvas); }
    }
    requestAnimationFrame(step);
  }

  // When there is a success message on the page, run confetti and auto fade the message
  var successMsg = document.querySelector('.success-anim');
  if (successMsg){
    // ensure it's focusable for screen readers and focus it so assistive tech announces it
    successMsg.setAttribute('tabindex', '-1');
    try { successMsg.focus({ preventScroll: false }); } catch (e) { successMsg.focus(); }

    // set up motion toggle
    var motionToggle = document.getElementById('motionToggle');
    if (motionToggle){
      motionToggle.addEventListener('click', function(){
        var pressed = this.getAttribute('aria-pressed') === 'true';
        this.setAttribute('aria-pressed', String(!pressed));
        if (!pressed) localStorage.setItem('disable_confetti','1'); else localStorage.removeItem('disable_confetti');
      });
      // reflect current state
      if (localStorage.getItem('disable_confetti') === '1') motionToggle.setAttribute('aria-pressed','true');
    }

    // run confetti if allowed
    setTimeout(function(){ renderConfetti(2400); }, 150);

    // auto fade after a few seconds
    setTimeout(function(){ successMsg.classList.add('fade-out'); }, 5200);
  }

});
