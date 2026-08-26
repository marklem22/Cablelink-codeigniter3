<script src="https://widget-prime.rafflecopter.com/launch.js"></script>
<script>

const elements = document.querySelectorAll('.fade-in-up');

function revealOnScroll() {
  const trigger = window.innerHeight * 0.85;

  elements.forEach(el => {
    const top = el.getBoundingClientRect().top;
    if (top < trigger) {
      el.classList.add('active');
    }
  });
}

window.addEventListener('scroll', revealOnScroll);
revealOnScroll();


</script>