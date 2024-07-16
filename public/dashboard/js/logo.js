document.addEventListener("DOMContentLoaded", function () {
    const logoImage = document.getElementById('logoImage');
    const img1  = document.getElementById('img1')
    const favicon  = document.getElementById('favicon')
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
                logoImage.src = src;
                img1.src = src;
                favicon.href= srccomptabiliteer pour tous les étudiatns (total , payer ,  restant);
voir plus  vers  la vue comptabilité;
détails payement de la journée ;
ressources financier de la journée ;
Formations payer pour un  étudiants ;
            } else {
                setLogoImage(index + 1);
            }
        });
    }

    setLogoImage();
});
