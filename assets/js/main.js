// Modern interactive animations and form validation
document.addEventListener('DOMContentLoaded',function(){
  // FORM VALIDATION
  var cf = document.getElementById('contactForm');
  if(cf){
    cf.addEventListener('submit',function(e){
      var em = cf.querySelector('input[name=email]').value;
      if(!em || em.indexOf('@')===-1){
        e.preventDefault();alert('Please provide a valid email');
      }
    });
  }

  // SCROLL ANIMATIONS - Add animation class to elements as they scroll into view
  const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -100px 0px'
  };

  const observer = new IntersectionObserver(function(entries){
    entries.forEach(function(entry){
      if(entry.isIntersecting){
        entry.target.style.opacity = '1';
        entry.target.style.animation = entry.target.getAttribute('data-animation') || 'fadeInUp 0.8s ease-out';
        observer.unobserve(entry.target);
      }
    });
  }, observerOptions);

  // Observe all animated elements
  document.querySelectorAll('.feature-box, .project-card, .stat-card, .service-card').forEach(function(el){
    el.style.opacity = '0';
    el.setAttribute('data-animation', 'fadeInUp 0.8s ease-out');
    observer.observe(el);
  });

  // INTERACTIVE BUTTON EFFECTS
  document.querySelectorAll('.btn').forEach(function(btn){
    btn.addEventListener('mouseenter', function(){
      this.style.transition = 'all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1)';
    });
  });

  // STAT NUMBER COUNTER ANIMATION
  const animateCounter = function(element) {
    const target = parseInt(element.getAttribute('data-target')) || parseInt(element.textContent);
    const duration = 1000;
    const start = performance.now();
    
    const updateCounter = function(currentTime) {
      const elapsed = currentTime - start;
      const progress = Math.min(elapsed / duration, 1);
      const current = Math.floor(target * progress);
      element.textContent = current.toLocaleString();
      
      if(progress < 1) {
        requestAnimationFrame(updateCounter);
      }
    };
    
    requestAnimationFrame(updateCounter);
  };

  // Trigger counter animation on scroll or load
  const statNumbers = document.querySelectorAll('.stat-number');
  if(statNumbers.length > 0) {
    const statsObserver = new IntersectionObserver(function(entries){
      entries.forEach(function(entry){
        if(entry.isIntersecting && !entry.target.classList.contains('counted')){
          animateCounter(entry.target);
          entry.target.classList.add('counted');
        }
      });
    }, {threshold: 0.5});

    statNumbers.forEach(function(num){
      statsObserver.observe(num);
    });
  }

  // SMOOTH PROGRESS BAR FILL ON LOAD
  const progressBars = document.querySelectorAll('.progress > div');
  progressBars.forEach(function(bar){
    if(bar.parentElement.offsetParent !== null) { // Check if visible
      const width = bar.style.width;
      bar.style.width = '0';
      setTimeout(function(){
        bar.style.width = width;
      }, 100);
    }
  });

  // PARALLAX SCROLL EFFECT ON HERO (subtle)
  window.addEventListener('scroll', function(){
    const hero = document.querySelector('.hero');
    if(hero){
      const scrolled = window.pageYOffset;
      const heroTop = hero.offsetTop;
      if(scrolled < heroTop + hero.offsetHeight){
        hero.style.backgroundPosition = '0 ' + (scrolled * 0.5) + 'px';
      }
    }
  });

  // RIPPLE EFFECT ON BUTTON CLICK
  document.querySelectorAll('.btn').forEach(function(btn){
    btn.addEventListener('click', function(e){
      if(this.querySelector('.ripple')) {
        this.querySelector('.ripple').remove();
      }
      
      const ripple = document.createElement('span');
      ripple.classList.add('ripple');
      const rect = this.getBoundingClientRect();
      const size = Math.max(rect.width, rect.height);
      const x = e.clientX - rect.left - size / 2;
      const y = e.clientY - rect.top - size / 2;
      
      ripple.style.width = ripple.style.height = size + 'px';
      ripple.style.left = x + 'px';
      ripple.style.top = y + 'px';
      this.appendChild(ripple);
    });
  });
});

