/* Função que desabilita categorias selecionadas em massa por meio de uma requisição AJAX. por dois segundos */
(function ($) {
    $(document).on('click', '#bulk_edit', function () {
        const taxonomy = $('select[name="taxonomy"]').val();
        const bulkDisableChecked = $('input[name="bulk_disable_category"]:checked').length > 0;

        if (taxonomy === 'category' && bulkDisableChecked) {
            const termIDs = [];
            $('input[name="bulk_edit"]:checked').each(function () {
                termIDs.push($(this).val());
            });

            $.ajax({
                url: ajaxurl,
                type: 'POST',
                data: {
                    action: 'bulk_edit_disable_categories',
                    term_ids: termIDs,
                    disable: 1,
                },
                success: function () {
                    location.reload();
                },
            });
        }
    });
})(jQuery);
