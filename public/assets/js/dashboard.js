document.querySelectorAll('[data-counter]').forEach(function(element){element.textContent=Number(element.dataset.counter||0).toLocaleString('fr-FR')});
