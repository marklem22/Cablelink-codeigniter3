
<script>
	document.addEventListener("DOMContentLoaded", function () {
    const cards = document.querySelectorAll(".card");
	const title = document.querySelector(".internet-title");
  	const title2 = document.querySelector(".corporate-title");
	const title3 = document.querySelector(".cable-tv");
	const sections = document.querySelectorAll(".section");

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const card = entry.target;
                const index = Array.from(cards).indexOf(card);

                // add delay for stagger effect
                setTimeout(() => {
                    card.classList.add("in-view");
                }, index * 150); // 150ms between each card

                observer.unobserve(card); // animate only once
            }
        });
    }, {
        threshold: 0.2 // trigger when 20% visible
    });

    cards.forEach(card => observer.observe(card));
	sections.forEach(section => observer.observe(section));
	    if (title) observer.observe(title);
		if (title2) observer.observe(title2);
		if (title3) observer.observe(title3); 
});

</script>
