document.querySelectorAll('.signature input[type="checkbox"]').forEach(function(box){box.addEventListener('change',function(){box.closest('.signature').classList.toggle('signed',box.checked)})});
