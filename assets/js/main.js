document.addEventListener('DOMContentLoaded', () => {
  // simple scroll shadow effect
  const nav = document.querySelector('.navbar');
  const onScroll = () => {
    if(window.scrollY > 10) nav.classList.add('shadow-sm');
    else nav.classList.remove('shadow-sm');
  };
  onScroll(); window.addEventListener('scroll', onScroll);
});
