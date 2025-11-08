document.addEventListener('DOMContentLoaded', function() {
    const slider = document.getElementById('categorySlider');


    const isRTL = document.documentElement.dir === 'rtl' || 
                  getComputedStyle(document.documentElement).direction === 'rtl';


    const card = slider.querySelector('.category-card');
    if (!card) return;
    
    const cardStyle = window.getComputedStyle(card);
    const cardWidth = card.offsetWidth + parseInt(cardStyle.marginRight || cardStyle.marginLeft);

    let scrollAmount = 5;

    function updateMaxScroll() {
        return slider.scrollWidth - slider.clientWidth;
    }

    // function scrollSlider(amount) {
    //     if (isRTL) {
           
    //         slider.scrollTo({ left: -amount, behavior: 'smooth' });
    //     } else {
    //         slider.scrollTo({ left: amount, behavior: 'smooth' });
    //     }
    // }

    // تشغيل تلقائي (auto slide) - اختياري
    setInterval(() => {
        const maxScroll = updateMaxScroll();
        if (scrollAmount < maxScroll) {
            scrollAmount += cardWidth;
        } else {
            scrollAmount = 0;
        }
        scrollSlider(scrollAmount);
    }, 4000);
});
