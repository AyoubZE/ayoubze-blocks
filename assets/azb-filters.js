(function(){
  function init(){
    document.querySelectorAll('[data-azb-filter-root]').forEach(function(root){
      if(root.__abwInit) return;
      root.__abwInit = true;

      var cards = Array.from(root.querySelectorAll('[data-azb-card]'));
      var pills = Array.from(root.querySelectorAll('[data-azb-pill]'));
      var search = root.querySelector('[data-azb-search]');

      function apply(){
        var activeCat = (root.getAttribute('data-azb-active-cat') || 'all').toLowerCase();
        var q = (search && search.value ? search.value : '').trim().toLowerCase();

        cards.forEach(function(card){
          var cats = (card.getAttribute('data-azb-cats') || '').toLowerCase();
          var text = (card.getAttribute('data-azb-text') || '').toLowerCase();

          var okCat = (activeCat === 'all') || cats.split(',').map(s=>s.trim()).includes(activeCat);
          var okQ = (!q) || text.includes(q);
          card.style.display = (okCat && okQ) ? '' : 'none';
        });
      }

      pills.forEach(function(p){
        p.addEventListener('click', function(){
          pills.forEach(x=>x.classList.remove('active'));
          p.classList.add('active');
          root.setAttribute('data-azb-active-cat', p.getAttribute('data-azb-pill') || 'all');
          apply();
        });
      });

      if(search){
        search.addEventListener('input', apply);
      }

      // default
      var first = pills.find(x=>x.classList.contains('active')) || pills[0];
      if(first){
        root.setAttribute('data-azb-active-cat', first.getAttribute('data-azb-pill') || 'all');
      }
      apply();
    });
  }

  if(document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();

  // Elementor live preview - with proper checks
  if(typeof window.elementorFrontend !== 'undefined' && window.elementorFrontend.hooks && typeof window.elementorFrontend.hooks.addAction === 'function'){
    window.elementorFrontend.hooks.addAction('frontend/element_ready/global', init);
  }
})();
