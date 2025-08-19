jQuery(function ($) {
  $(document).on("submit", "#eviction-calculator-form", function (e) {
    e.preventDefault();
    const data = $(this).serialize();
    $.post(
      fes_ec_ajax.url,
      {
        action: "fes_ec_calculate",
        ...Object.fromEntries(new URLSearchParams(data)),
      },
      function (res) {
        $("#eviction-cost-result").html(
          `<p><div class="calc-result"><strong>Estimated Cost:</strong> ${res.formatted}</p><p>*Prices are “and up.” Actual cost may vary.</p>`
        );
      }
    );
  });
});
