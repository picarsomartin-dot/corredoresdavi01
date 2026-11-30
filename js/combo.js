(function () {
  document.addEventListener("DOMContentLoaded", () => {
    const scriptUrl =
      "https://storage.googleapis.com/liferaycloud-cdn-product-experience-manager-assets-prd/script/liferay-product-experience-manager.umd.min.js";

    const script = document.createElement("script");

    script.type = "text/javascript";
    script.async = true;
    script.src = scriptUrl;

    document.body.appendChild(script);
  });
})();

