/* Gargotte — interactions de l'interface */
(function () {
    'use strict';

    /* Messages flash : fermeture manuelle */
    document.querySelectorAll('[data-dismiss-flash]').forEach(function (button) {
        button.addEventListener('click', function () {
            var flash = button.closest('.flash');
            if (flash) {
                flash.remove();
            }
        });
    });

    /* Boutons « Page précédente » */
    document.querySelectorAll('[data-back]').forEach(function (button) {
        button.addEventListener('click', function () {
            window.history.back();
        });
    });

    /* Recherche avec temporisation */
    document.querySelectorAll('[data-search-debounce]').forEach(function (input) {
        var form = input.closest('form');
        if (!form) {
            return;
        }
        var initial = input.value;
        var timer = null;

        input.addEventListener('input', function () {
            window.clearTimeout(timer);
            timer = window.setTimeout(function () {
                if (input.value === initial) {
                    return;
                }
                initial = input.value;
                if (typeof form.requestSubmit === 'function') {
                    form.requestSubmit();
                } else {
                    form.submit();
                }
            }, 550);
        });
    });

    /* Perte de connexion : saisie conservée, réessai sans double envoi */
    var offlineBanner = document.getElementById('offline-banner');
    var offlineMessage = document.getElementById('offline-message');
    var offlineRetry = document.getElementById('offline-retry');
    var pendingForm = null;

    function showOffline(form) {
        pendingForm = form || pendingForm;
        if (offlineBanner) {
            offlineBanner.hidden = false;
        }
        if (offlineMessage) {
            offlineMessage.textContent = 'Connexion perdue. Votre saisie est conservée sur cette page.';
        }
    }

    window.addEventListener('offline', function () { showOffline(pendingForm); });
    window.addEventListener('online', function () {
        if (pendingForm) {
            if (offlineBanner) { offlineBanner.hidden = false; }
            if (offlineMessage) { offlineMessage.textContent = 'Connexion retrouvée. Cliquez sur Réessayer pour envoyer une seule fois.'; }
        } else if (offlineBanner) { offlineBanner.hidden = true; }
    });
    if (offlineRetry) {
        offlineRetry.addEventListener('click', function () {
            if (!navigator.onLine) {
                showOffline(pendingForm);
                return;
            }
            if (offlineBanner) { offlineBanner.hidden = true; }
            if (pendingForm) {
                var form = pendingForm;
                pendingForm = null;
                if (typeof form.requestSubmit === 'function') { form.requestSubmit(); } else { form.submit(); }
            }
        });
    }
    if (!navigator.onLine) { showOffline(null); }

    /* Anti double-soumission et libellé de chargement */
    document.querySelectorAll('form[data-loading]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!navigator.onLine) {
                event.preventDefault();
                showOffline(form);
                return;
            }
            if (form.dataset.submitted === '1') {
                event.preventDefault();
                return;
            }
            form.dataset.submitted = '1';
            form.querySelectorAll('button[type="submit"]').forEach(function (button) {
                if (!button.dataset.originalLabel) {
                    button.dataset.originalLabel = button.textContent.trim();
                }
                var loadingLabel = button.getAttribute('data-loading-label');
                if (loadingLabel) {
                    button.textContent = loadingLabel;
                }
                button.disabled = true;
                button.setAttribute('aria-busy', 'true');
            });
        });
    });

    /* Selects personnalisés */
    var openSelect = null;

    function chevron() {
        return '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" ' +
            'fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" ' +
            'stroke-linejoin="round" class="icon" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>';
    }

    function enhanceSelect(select) {
        if (!select || select.dataset.enhanced === '1') {
            return;
        }
        select.dataset.enhanced = '1';
        select.classList.add('custom-select__native');
        select.setAttribute('tabindex', '-1');

        var wrapper = document.createElement('div');
        wrapper.className = 'custom-select' +
            (select.classList.contains('field__select--sm') ? ' custom-select--sm' : '');

        var button = document.createElement('button');
        button.type = 'button';
        button.className = 'custom-select__button';
        button.setAttribute('aria-haspopup', 'listbox');
        button.setAttribute('aria-expanded', 'false');

        var value = document.createElement('span');
        value.className = 'custom-select__value';

        var list = document.createElement('ul');
        list.className = 'custom-select__list';
        list.setAttribute('role', 'listbox');
        list.hidden = true;

        button.appendChild(value);
        button.insertAdjacentHTML('beforeend', chevron());
        wrapper.appendChild(button);
        wrapper.appendChild(list);
        select.insertAdjacentElement('afterend', wrapper);

        function optionLabel() {
            var option = select.options[select.selectedIndex];
            return option ? option.textContent.trim() : '';
        }

        function sync() {
            value.textContent = optionLabel();
            var isPlaceholder = !select.value || select.value === '';
            value.classList.toggle('is-placeholder', isPlaceholder);
            list.innerHTML = '';

            Array.prototype.forEach.call(select.options, function (option, index) {
                var item = document.createElement('li');
                item.className = 'custom-select__option';
                item.setAttribute('role', 'option');
                item.setAttribute('tabindex', '-1');
                item.dataset.index = String(index);
                item.textContent = option.textContent.trim();
                if (option.disabled) {
                    item.setAttribute('aria-disabled', 'true');
                }
                if (index === select.selectedIndex) {
                    item.classList.add('is-selected');
                    item.setAttribute('aria-selected', 'true');
                } else {
                    item.setAttribute('aria-selected', 'false');
                }
                list.appendChild(item);
            });
        }

        function close(returnFocus) {
            list.hidden = true;
            button.setAttribute('aria-expanded', 'false');
            if (openSelect === wrapper) {
                openSelect = null;
            }
            if (returnFocus) {
                button.focus();
            }
        }

        function open(focusSelected) {
            if (openSelect && openSelect !== wrapper) {
                var otherButton = openSelect.querySelector('.custom-select__button');
                if (otherButton) {
                    openSelect.querySelector('.custom-select__list').hidden = true;
                    otherButton.setAttribute('aria-expanded', 'false');
                }
            }
            list.hidden = false;
            button.setAttribute('aria-expanded', 'true');
            openSelect = wrapper;
            if (focusSelected) {
                var current = list.querySelector('.is-selected');
                var target = current || list.querySelector('.custom-select__option');
                if (target) {
                    target.focus();
                }
            }
        }

        function choose(index) {
            var option = select.options[index];
            if (!option || option.disabled) {
                return;
            }
            select.selectedIndex = index;
            sync();
            close(true);
            select.dispatchEvent(new Event('change', { bubbles: true }));
        }

        button.addEventListener('click', function () {
            if (list.hidden) {
                open(false);
            } else {
                close(false);
            }
        });

        button.addEventListener('keydown', function (event) {
            if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                event.preventDefault();
                open(true);
            } else if (event.key === 'Escape') {
                close(false);
            }
        });

        list.addEventListener('click', function (event) {
            var option = event.target.closest('.custom-select__option');
            if (option) {
                choose(Number(option.dataset.index));
            }
        });

        list.addEventListener('keydown', function (event) {
            var focused = document.activeElement;
            var options = Array.prototype.filter.call(
                list.querySelectorAll('.custom-select__option'),
                function (option) { return option.getAttribute('aria-disabled') !== 'true'; }
            );
            var position = options.indexOf(focused);

            if (event.key === 'ArrowDown') {
                event.preventDefault();
                var next = options[Math.min(options.length - 1, position + 1)];
                if (next) { next.focus(); }
            } else if (event.key === 'ArrowUp') {
                event.preventDefault();
                var previous = options[Math.max(0, position - 1)];
                if (previous) { previous.focus(); }
            } else if (event.key === 'Home') {
                event.preventDefault();
                if (options[0]) { options[0].focus(); }
            } else if (event.key === 'End') {
                event.preventDefault();
                if (options[options.length - 1]) { options[options.length - 1].focus(); }
            } else if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                if (focused && focused.dataset.index !== undefined) {
                    choose(Number(focused.dataset.index));
                }
            } else if (event.key === 'Escape') {
                event.preventDefault();
                close(true);
            } else if (event.key === 'Tab') {
                close(false);
            }
        });

        select.addEventListener('change', sync);

        sync();
    }

    document.querySelectorAll('select[data-custom]').forEach(enhanceSelect);

    document.addEventListener('click', function (event) {
        if (openSelect && !openSelect.contains(event.target)) {
            var button = openSelect.querySelector('.custom-select__button');
            var list = openSelect.querySelector('.custom-select__list');
            if (list) { list.hidden = true; }
            if (button) { button.setAttribute('aria-expanded', 'false'); }
            openSelect = null;
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && openSelect) {
            var button = openSelect.querySelector('.custom-select__button');
            var list = openSelect.querySelector('.custom-select__list');
            if (list) { list.hidden = true; }
            if (button) {
                button.setAttribute('aria-expanded', 'false');
                button.focus();
            }
            openSelect = null;
        }
    });

    /* Formulaire de commande : lignes dynamiques et total */
    var orderForm = document.querySelector('[data-order-form]');
    if (orderForm) {
        var dataNode = document.getElementById('produits-data');
        var products = {};
        if (dataNode) {
            try {
                products = JSON.parse(dataNode.textContent);
            } catch (error) {
                products = {};
            }
        }

        var lines = orderForm.querySelector('[data-lines]');
        var template = document.getElementById('ligne-modele');
        var totalNode = orderForm.querySelector('[data-order-total]');
        var currency = orderForm.getAttribute('data-currency') || '€';
        var counter = lines ? lines.querySelectorAll('[data-line]').length : 0;

        var formatter = new Intl.NumberFormat('fr-FR', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });

        function lineTotal(row) {
            var select = row.querySelector('[data-line-product]');
            var quantityInput = row.querySelector('[data-line-quantity]');
            var unitNode = row.querySelector('[data-line-unit]');
            var totalLineNode = row.querySelector('[data-line-total]');
            var product = select ? products[select.value] : null;
            var quantity = quantityInput ? parseInt(quantityInput.value, 10) : 0;
            if (!quantity || quantity < 0) {
                quantity = 0;
            }

            if (!product) {
                if (unitNode) { unitNode.textContent = '—'; }
                if (totalLineNode) { totalLineNode.textContent = '—'; }
                return 0;
            }

            var unit = Number(product.price) || 0;
            var lineAmount = unit * quantity;
            if (unitNode) { unitNode.textContent = formatter.format(unit) + ' ' + currency; }
            if (totalLineNode) { totalLineNode.textContent = formatter.format(lineAmount) + ' ' + currency; }
            return lineAmount;
        }

        function refreshTotal() {
            if (!totalNode || !lines) {
                return;
            }
            var total = 0;
            lines.querySelectorAll('[data-line]').forEach(function (row) {
                total += lineTotal(row);
            });
            totalNode.textContent = formatter.format(total) + ' ' + currency;
        }

        function addLine() {
            if (!template || !lines) {
                return;
            }
            var fragment = template.content.cloneNode(true);
            var row = fragment.querySelector('[data-line]');
            var index = counter;
            counter += 1;

            var select = row.querySelector('[data-line-product]');
            select.name = 'lines[' + index + '][product_id]';
            select.id = 'ligne-produit-' + index;
            var selectLabel = row.querySelector('.line-row__product .field__label');
            if (selectLabel) { selectLabel.setAttribute('for', select.id); }

            var quantity = row.querySelector('[data-line-quantity]');
            quantity.name = 'lines[' + index + '][quantity]';
            quantity.id = 'ligne-quantite-' + index;
            var quantityLabel = row.querySelector('.line-row__quantity .field__label');
            if (quantityLabel) { quantityLabel.setAttribute('for', quantity.id); }

            lines.appendChild(fragment);
            var inserted = lines.lastElementChild;
            enhanceSelect(inserted.querySelector('[data-line-product]'));
            refreshTotal();
            if (select) { select.focus(); }
        }

        lines.addEventListener('change', function (event) {
            if (event.target.matches('[data-line-product]') || event.target.matches('[data-line-quantity]')) {
                refreshTotal();
            }
        });

        lines.addEventListener('input', function (event) {
            if (event.target.matches('[data-line-quantity]')) {
                refreshTotal();
            }
        });

        lines.addEventListener('click', function (event) {
            var remove = event.target.closest('[data-remove-line]');
            if (!remove) {
                return;
            }
            var row = remove.closest('[data-line]');
            if (!row) {
                return;
            }
            var rows = lines.querySelectorAll('[data-line]');
            if (rows.length > 1) {
                row.remove();
            } else {
                var select = row.querySelector('[data-line-product]');
                var quantity = row.querySelector('[data-line-quantity]');
                if (select) {
                    select.selectedIndex = 0;
                    select.dispatchEvent(new Event('change', { bubbles: true }));
                }
                if (quantity) {
                    quantity.value = '1';
                }
            }
            refreshTotal();
        });

        var addButton = orderForm.querySelector('[data-add-line]');
        if (addButton) {
            addButton.addEventListener('click', addLine);
        }

        refreshTotal();
    }
})();
