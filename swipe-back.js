// swipe-back.js
(function () {
  let touchstartX = 0;
  let touchstartY = 0;
  let isSwiping = false;

  const edgeThreshold = 40; // User must start swipe within 40px left edge
  const swipeThreshold = 80; // Minimum distance to swipe left to trigger back action

  document.addEventListener('touchstart', function (e) {
    // Detect swipe from left edge only
    if (e.changedTouches[0].clientX > edgeThreshold) {
      return;
    }
    touchstartX = e.changedTouches[0].screenX;
    touchstartY = e.changedTouches[0].screenY;
    isSwiping = true;

    // Disable transition for instantaneous dragging
    document.body.style.transition = 'none';
  }, { passive: true });

  document.addEventListener('touchmove', function (e) {
    if (!isSwiping) return;

    let currentX = e.changedTouches[0].screenX;
    let deltaX = currentX - touchstartX;
    let currentY = e.changedTouches[0].screenY;
    let deltaY = Math.abs(currentY - touchstartY);

    // Check if it's more of a horizontal swipe than a vertical scroll
    if (deltaX > 0 && deltaX > deltaY) {
      if (e.cancelable) {
        e.preventDefault(); // Stop horizontal scrolling
      }
      document.body.style.transform = `translateX(${deltaX}px)`;
      document.body.style.opacity = 1 - (deltaX / window.innerWidth) * 0.4;

      // Add a box shadow to show depth
      document.body.style.boxShadow = "-10px 0 20px rgba(0,0,0,0.1)";
    } else if (deltaY > deltaX) {
      // Assume user is scrolling vertically and trying to swipe back
      isSwiping = false;
      document.body.style.transform = '';
      document.body.style.opacity = '1';
    }
  }, { passive: false });

  document.addEventListener('touchend', function (e) {
    if (!isSwiping) return;
    isSwiping = false;

    let touchendX = e.changedTouches[0].screenX;
    let swipeDistX = touchendX - touchstartX;

    // smooth transition back or to new page
    document.body.style.transition = 'transform 0.3s ease-out, opacity 0.3s ease-out';

    if (swipeDistX >= swipeThreshold) {
      document.body.style.transform = `translateX(100vw)`;
      document.body.style.opacity = '0';

      setTimeout(() => {
        window.history.back();
      }, 300);
    } else {
      // Return to original state
      document.body.style.transform = '';
      document.body.style.opacity = '1';

      setTimeout(() => {
        document.body.style.boxShadow = '';
      }, 300);
    }
  }, { passive: true });

  // Handle pages loaded back from cache (BFCache)
  window.addEventListener('pageshow', function (event) {
    document.body.style.transition = 'none';
    document.body.style.transform = '';
    document.body.style.opacity = '1';
    document.body.style.boxShadow = '';
  });
})();
