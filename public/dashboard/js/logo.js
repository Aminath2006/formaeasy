document.addEventListener("DOMContentLoaded", function () {
    const logoImage = document.getElementById('logoImage');
    const img1  = document.getElementById('img1')
    const directoryPath = '/storage/customize/logo/';
    const extensions = ['jpg', 'png', 'svg', 'ico', 'jpeg'];

    function checkImage(src, callback) {
        const img = new Image();
        img.onload = function () {
            callback(true);
        };
        img.onerror = function () {
            callback(false);
        };
        img.src = src;
    }

    function setLogoImage(index = 0) {
        if (index >= extensions.length) {
            console.error('Aucun fichier logo trouvé.');
            return;
        }

        const src = `${directoryPath}logo.${extensions[index]}`;
        checkImage(src, function (exists) {
            if (exists) {
                if(logoImage)
                {
                    logoImage.src = src;
                }
                if (img1)
                {
                    img1.src = src;
                }

            } else {
                setLogoImage(index + 1);
            }
        });
    }

    setLogoImage();
});
