(function ($) {
  "use strict";

  $(function () {
    const $generateBtn = $("#kaocg-generate-btn");
    const $loader = $("#kaocg-loader");
    const $outputContainer = $("#kaocg-output-container");
    const $placeholder = $("#kaocg-output-empty");

    /**
     * 1. Modern Tab Switching Logic
     */
    $(".kaocg-tab-trigger").on("click", function (e) {
      e.preventDefault();

      const target = $(this).data("target");

      // Update tab button styling
      $(".kaocg-tab-trigger").removeClass("active");
      $(this).addClass("active");

      // Switch content panels with a smooth fade effect
      $(".kaocg-panel").hide();
      $("#kaocg-tab-" + target).fadeIn(300);
    });

    /**
     * 2. AI Generation Logic (Omnichannel Studio)
     */
    $generateBtn.on("click", function () {
      const prompt = $("#kaocg-prompt").val();

      if (!prompt) {
        alert("Please describe your campaign strategy first.");
        return;
      }

      // UI Feedback: Disable button and show loader
      $generateBtn.attr("disabled", true).addClass("loading");
      $loader.show();

      // AJAX Request
      $.ajax({
        url: ajaxurl,
        type: "POST",
        data: {
          action: "kaocg_generate_campaign",
          nonce: kaocg_data.nonce,
          prompt: prompt,
        },
        success: function (response) {
          if (response.success) {
            const data = response.data;

            // Inject results into the new UI structure
            // Email
            $("#kaocg-email-subject").val(data.email.subject);
            $("#kaocg-email-preview").html(data.email.body);

            // WhatsApp
            $("#kaocg-whatsapp-body").val(data.whatsapp.body);
            // If you have a visual WhatsApp mockup, inject here
            $(".whatsapp-mock").html(data.whatsapp.body.replace(/\n/g, "<br>"));

            // Ads
            $("#kaocg-ads-headline-display").text(data.ads.headline);
            $("#kaocg-ads-body-display").text(data.ads.body);

            // Switch from Placeholder to Output Container
            $placeholder.hide();
            $outputContainer.fadeIn(500);
          } else {
            alert("Kaddora AI Error: " + response.data.message);
          }
        },
        error: function () {
          alert(
            "Could not connect to the AI Engine. Please check your internet or API key.",
          );
        },
        complete: function () {
          $generateBtn.attr("disabled", false).removeClass("loading");
          $loader.hide();
        },
      });
    });

    /**
     * 3. Save to Database Logic
     */
    // Replace your old "Save Draft Logic" with this:
    $("#kaocg-save-campaign").on("click", function () {
      const $btn = $(this);

      // Gather data from the builder fields
      const campaignData = {
        action: "kaocg_save_campaign",
        nonce: kaocg_data.nonce,
        campaign_name: "AI Campaign - " + new Date().toLocaleDateString(), // Or add a name field
        prompt: $("#kaocg-prompt").val(),
        email_content:
          $("#kaocg-email-subject").val() +
          "\n\n" +
          $("#kaocg-email-preview").html(),
        whatsapp_content: $("#kaocg-whatsapp-body").val(),
        ads_content:
          $("#kaocg-ads-headline-display").text() +
          " | " +
          $("#kaocg-ads-body-display").text(),
      };

      $btn.text("Saving...").attr("disabled", true);

      $.post(ajaxurl, campaignData, function (response) {
        if (response.success) {
          alert(response.data.message);
          // Optional: Redirect to the Campaign List page
          window.location.href = "admin.php?page=kaocg-list";
        } else {
          alert("Error: " + response.data.message);
        }
        $btn.text("Save to Campaigns").attr("disabled", false);
      });
    });
  });
})(jQuery);
