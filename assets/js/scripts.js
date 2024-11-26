jQuery(document).ready(function ($) {
    let file_frame;

    // Attiva il color picker di WordPress
    $('.webclp-color-picker').wpColorPicker();

    // Funzione per mostrare/nascondere i campi in base al tipo di sfondo selezionato
    function toggleBackgroundFields() {
        const backgroundType = $('select[name="webclp_background_type"]').val();


        // Nascondi tutti i campi inizialmente con una transizione
        $('#webclp_background_image_field').closest('tr').slideUp(300);
        $('#webclp_background_image_field').slideUp(300);  
        $('#webclp_gradient_fields').closest('tr').slideUp(300);
        $('#webclp_gradient_fields').slideUp(300);

        // Gestione della visibilità dei campi
        if (backgroundType === 'image') {
            $('#webclp_background_image_field').closest('tr').slideDown(300); 
            $('#webclp_background_image_field').slideDown(300); 
        } else if (backgroundType === 'gradient') {
            $('#webclp_gradient_fields').closest('tr').slideDown(300); 
            $('#webclp_gradient_fields').slideDown(300); 
        }
    }

    // Chiama la funzione quando la pagina è caricata per impostare correttamente la visibilità
    toggleBackgroundFields();

    // Evento per gestire il cambio dell'opzione del tipo di sfondo
    $('select[name="webclp_background_type"]').on('change', toggleBackgroundFields);

    // Gestione del caricamento dell'immagine di sfondo
    $('#webclp_image_upload_button').on('click', function (event) {
        event.preventDefault();

        // Evita di creare una nuova finestra se già esiste
        if (file_frame) {
            file_frame.open();
            return;
        }

        file_frame = wp.media.frames.file_frame = wp.media({
            title: 'Select a Background Image',
            button: {
                text: 'Use this image',
            },
            multiple: false
        });

        // Una volta selezionata l'immagine
        file_frame.on('select', function () {
            const attachment = file_frame.state().get('selection').first().toJSON();
            $('#webclp_background_image').val(attachment.url);
        });

        file_frame.open();
    });

    // Rimuovi immagine di sfondo
    $('#webclp_remove_background_image_button').on('click', function () {
        $('#webclp_background_image').val('');
    });

    // Gestione del caricamento del logo
    $('#webclp_upload_logo_button').on('click', function (event) {
        event.preventDefault();

        // Evita di creare una nuova finestra se già esiste
        if (file_frame) {
            file_frame.open();
            return;
        }

        file_frame = wp.media.frames.file_frame = wp.media({
            title: 'Select a Logo',
            button: {
                text: 'Use this logo',
            },
            multiple: false
        });

        // Una volta selezionato il logo
        file_frame.on('select', function () {
            const attachment = file_frame.state().get('selection').first().toJSON();
            $('#webclp_custom_logo').val(attachment.url);
        });

        file_frame.open();
    });

    // Rimuovi logo
    $('#webclp_remove_logo_button').on('click', function () {
        $('#webclp_custom_logo').val('');
    });
});
