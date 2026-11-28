{{--
    Front-end date validation + live price summary for rental forms.
    The form needs: data-rental-form, and inside it
      [data-start], [data-end]          date inputs
      [data-rate-select] (option[data-rate])  OR  data-rate="75.00" on the form
      [data-summary-days], [data-summary-total], [data-date-error]  (optional outputs)
    Days are counted as nights: Dec 1 -> Dec 4 = 3 days. The server uses the same rule.
--}}
<script>
document.querySelectorAll('[data-rental-form]').forEach(function (form) {
    var start = form.querySelector('[data-start]');
    var end = form.querySelector('[data-end]');
    var rateSelect = form.querySelector('[data-rate-select]');
    var daysOut = form.querySelector('[data-summary-days]');
    var totalOut = form.querySelector('[data-summary-total]');
    var errorOut = form.querySelector('[data-date-error]');
    var placeholder = daysOut ? daysOut.textContent : '';

    // Parse "YYYY-MM-DD" as a UTC date so daylight-saving changes never skew the day count
    function toUTC(value) {
        if (!value) return null;
        var p = value.split('-');
        return Date.UTC(+p[0], +p[1] - 1, +p[2]);
    }
    function addDays(value, n) {
        var d = new Date(toUTC(value) + n * 86400000);
        return d.toISOString().slice(0, 10);
    }
    function rate() {
        if (rateSelect) {
            var opt = rateSelect.options[rateSelect.selectedIndex];
            return opt && opt.dataset.rate ? parseFloat(opt.dataset.rate) : null;
        }
        return form.dataset.rate ? parseFloat(form.dataset.rate) : null;
    }
    function money(n) {
        return '$' + n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function update() {
        // End date can never be on or before the start date
        if (start.value) end.min = addDays(start.value, 1);

        var s = toUTC(start.value), e = toUTC(end.value);
        var invalid = s !== null && e !== null && e <= s;
        end.setCustomValidity(invalid ? 'End date must be after the start date.' : '');
        if (errorOut) errorOut.classList.toggle('hidden', !invalid);

        if (!daysOut) return;
        var r = rate();
        if (s === null || e === null || invalid || r === null) {
            daysOut.textContent = placeholder;
            if (totalOut) totalOut.textContent = '';
            return;
        }
        var days = Math.round((e - s) / 86400000);
        daysOut.textContent = days + (days === 1 ? ' day' : ' days') + ' × ' + money(r) + '/day';
        if (totalOut) totalOut.textContent = money(days * r);
    }

    [start, end, rateSelect].forEach(function (el) {
        if (el) { el.addEventListener('change', update); el.addEventListener('input', update); }
    });
    update();
});
</script>
