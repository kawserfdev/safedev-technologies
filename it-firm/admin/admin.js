(function () {
    var toggle = document.getElementById('menuToggle');
    var side = document.getElementById('side');
    if (toggle && side) {
        toggle.addEventListener('click', function () { side.classList.toggle('open'); });
    }

    function renumber(list) {
        list.querySelectorAll(':scope > .rep-row .rep-no').forEach(function (el, i) { el.textContent = i + 1; });
    }

    document.querySelectorAll('.repeater').forEach(function (rep) {
        var list = rep.querySelector('.rep-list');
        var tpl = rep.querySelector('template');

        rep.querySelector('.add-row').addEventListener('click', function () {
            var key = 'n' + Date.now().toString(36) + Math.random().toString(36).slice(2, 6);
            var holder = document.createElement('div');
            holder.innerHTML = tpl.innerHTML.split('__KEY__').join(key);
            var row = holder.firstElementChild;
            list.appendChild(row);
            renumber(list);
            var first = row.querySelector('input[type=text], textarea');
            if (first) first.focus();
        });

        list.addEventListener('click', function (e) {
            var btn = e.target.closest('button');
            var row = e.target.closest('.rep-row');
            if (!row) return;
            if (!btn) {
                if (e.target.closest('.rep-head')) row.classList.toggle('collapsed');
                return;
            }
            if (btn.hasAttribute('data-remove')) {
                if (confirm('এই আইটেমটা মুছে ফেলবেন?')) row.remove();
            } else if (btn.dataset.move === '-1' && row.previousElementSibling) {
                list.insertBefore(row, row.previousElementSibling);
            } else if (btn.dataset.move === '1' && row.nextElementSibling) {
                list.insertBefore(row.nextElementSibling, row);
            }
            renumber(list);
        });
    });

    document.addEventListener('change', function (e) {
        var input = e.target;
        if (input.type === 'color') {
            var code = input.parentNode.querySelector('code');
            if (code) code.textContent = input.value;
        }
        if (input.type === 'file' && input.files && input.files[0]) {
            var box = input.closest('.img-field');
            var preview = box && box.querySelector('.img-preview');
            if (preview) {
                var reader = new FileReader();
                reader.onload = function () { preview.innerHTML = '<img src="' + reader.result + '" alt="">'; };
                reader.readAsDataURL(input.files[0]);
            }
        }
    });
})();
