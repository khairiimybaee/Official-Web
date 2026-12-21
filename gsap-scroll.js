(function () {
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (reduce) return;
  function animateHeadings() {
    if (!window.gsap || !window.ScrollTrigger) return;
    gsap.registerPlugin(ScrollTrigger);
    document.querySelectorAll('h1,h2,h3,.hero-title,.heading h1,.section-title').forEach(function (heading) {
      if (heading.dataset.wordRevealDone || !heading.textContent.trim()) return;
      heading.dataset.wordRevealDone = '1';
      var walker = document.createTreeWalker(heading, NodeFilter.SHOW_TEXT), nodes = [], node;
      while ((node = walker.nextNode())) if (node.nodeValue.trim()) nodes.push(node);
      nodes.forEach(function (textNode) {
        var parts = textNode.nodeValue.split(/(\s+)/), fragment = document.createDocumentFragment();
        parts.forEach(function (part) {
          if (!part) return;
          if (/^\s+$/.test(part)) fragment.appendChild(document.createTextNode(part));
          else { var word = document.createElement('span'); word.className = 'gsap-word'; word.textContent = part; word.style.display = 'inline-block'; fragment.appendChild(word); }
        });
        textNode.parentNode.replaceChild(fragment, textNode);
      });
      var words = heading.querySelectorAll('.gsap-word');
      gsap.fromTo(words, { y: 24, opacity: 0, rotateX: -35 }, { y: 0, opacity: 1, rotateX: 0, duration: .58, stagger: .075, ease: 'power3.out', scrollTrigger: { trigger: heading, start: 'top 88%', once: true } });
    });
    ScrollTrigger.refresh();
  }
  function load() {
    if (window.gsap && window.ScrollTrigger) return animateHeadings();
    var core = document.createElement('script'); core.src = 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js';
    core.onload = function () { var plugin = document.createElement('script'); plugin.src = 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js'; plugin.onload = animateHeadings; document.head.appendChild(plugin); };
    document.head.appendChild(core);
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', load); else load();
})();
