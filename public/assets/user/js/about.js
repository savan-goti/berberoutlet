// Get the container and buttons
const scrollContainer = document.getElementById("scrollContainer");
const leftButton = document.getElementById("leftButton");
const rightButton = document.getElementById("rightButton");
// Scroll amount per click (in pixels)
const SCROLL_AMOUNT = 400;
// Function to update button visibility
function updateButtonVisibility() {
  if (scrollContainer.scrollLeft <= 0) {
    leftButton.classList.add("hidden");
  } else {
    leftButton.classList.remove("hidden");
  }
  if (
    scrollContainer.scrollLeft >=
    scrollContainer.scrollWidth - scrollContainer.clientWidth
  ) {
    rightButton.classList.add("hidden");
  } else {
    rightButton.classList.remove("hidden");
  }
}
// Initial check
updateButtonVisibility();
// Scroll event listener to update button visibility
scrollContainer.addEventListener("scroll", updateButtonVisibility);
leftButton.addEventListener("click", () => {
  scrollContainer.scrollBy({
    left: -SCROLL_AMOUNT,
    behavior: "smooth",
  });
});
rightButton.addEventListener("click", () => {
  scrollContainer.scrollBy({
    left: SCROLL_AMOUNT,
    behavior: "smooth",
  });
});
// Add event listeners to update button visibility after scrolling
scrollContainer.addEventListener("scroll", updateButtonVisibility);