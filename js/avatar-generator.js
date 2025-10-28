// js/avatar-generator.js

$(document).ready(function() {
    // ... (Variabel awal tetap sama) ...
    const $avatarPreview = $('#avatar-preview');
    const $avatarUrlResult = $('#avatar-url-result');
    const $btnCopyAvatarUrl = $('#btn-copy-avatar-url');
    const $btnGenerateAvatar = $('#btn-generate-avatar');
    const $avatarStyleSelect = $('#avatar-style'); // <-- Tambahkan selector dropdown
    let currentAvatarUrl = '';

    // --- Function to Generate Avatar URL ---
    function generateAvatarUrl() {
        console.log("DEBUG: generateAvatarUrl function called");

        if (typeof window.faker === 'undefined') {
            // ... (Error handling Faker tetap sama) ...
            return;
        }
        const fakerInstance = window.faker;
        console.log("DEBUG: Faker instance found");

        // --- Baca gaya dari dropdown ---
        const selectedStyle = $avatarStyleSelect.val(); // <-- Dapatkan value style yg dipilih
        if (!selectedStyle) {
            console.error("No avatar style selected!");
            $avatarUrlResult.val("ERROR: Please select an avatar style.");
            return;
        }
        console.log("DEBUG: Selected Style:", selectedStyle);
        // --- Akhir baca gaya ---

        try {
            // Buat seed acak
            const seed = fakerInstance.name.firstName() + fakerInstance.name.lastName() + fakerInstance.random.number(1000);

            // --- Gunakan gaya yang dipilih di URL ---
            currentAvatarUrl = `https://api.dicebear.com/8.x/${selectedStyle}/svg?seed=${encodeURIComponent(seed)}`;
            // --- Akhir penggunaan gaya ---

            console.log("DEBUG: Generated DiceBear URL:", currentAvatarUrl);
            $avatarUrlResult.val(currentAvatarUrl);
            // Muat gambar ke preview (tambahkan penanganan error load gambar)
            $avatarPreview.off('error'); // Hapus error handler lama
            $avatarPreview.attr('src', currentAvatarUrl).on('error', function() {
                 // Jika gambar gagal dimuat (misal karena style tidak valid/network error)
                 console.error("Error loading image preview for:", currentAvatarUrl);
                 $(this).attr('src', 'img/favicon.svg'); // Tampilkan ikon error
                 $avatarUrlResult.val("ERROR: Failed to load preview for the generated URL.");
            });

        } catch (error) {
            console.error("Error generating avatar URL:", error);
            $avatarUrlResult.val("Error generating URL. Check console.");
            $avatarPreview.attr('src', 'img/favicon.svg'); // Show default/error icon on error
            currentAvatarUrl = ''; // Reset stored URL
        }
    }

    // --- Function to Copy URL using execCommand (Fallback) ---
    function copyUsingExecCommand() {
        const urlToCopy = $avatarUrlResult.val();
        if (!urlToCopy) return;

        $avatarUrlResult.removeAttr('readonly'); // Temporarily remove readonly
        $avatarUrlResult.select(); // Select the text
        try {
            const successful = document.execCommand('copy'); // Attempt to copy
            if (successful) {
                console.log("DEBUG: Copied using execCommand");
                // Visual feedback
                const originalText = $btnCopyAvatarUrl.html();
                $btnCopyAvatarUrl.html('<span class="fa fa-check"></span> Copied!');
                setTimeout(() => {
                    $btnCopyAvatarUrl.html(originalText);
                }, 1500);
            } else {
                 console.error('Failed to copy using execCommand.');
                 alert('Failed to copy URL.'); // Notify user on failure
            }
        } catch (err) {
            console.error('Error copying with execCommand: ', err);
            alert('Failed to copy URL.'); // Notify user on error
        } finally {
            $avatarUrlResult.attr('readonly', true); // Restore readonly attribute
            if (window.getSelection) { // Deselect text
              window.getSelection().removeAllRanges();
            } else if (document.selection) {
              document.selection.empty();
            }
        }
    }


    // --- Event Listener for Generate Button ---
    $btnGenerateAvatar.on('click', function() {
        console.log("DEBUG: Generate Avatar button clicked!");
        generateAvatarUrl();
    });

    // --- Event Listener for Copy Button ---
    $btnCopyAvatarUrl.on('click', function() {
        console.log("DEBUG: Copy Avatar URL button clicked!");
        const urlToCopy = $avatarUrlResult.val(); // Get the URL from the input

        if (!urlToCopy) {
            console.log("DEBUG: No URL to copy.");
            return; // Do nothing if the input is empty
        }

        // Try using the modern navigator.clipboard API first
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(urlToCopy).then(() => {
                // Success
                console.log("DEBUG: Copied using clipboard API");
                const originalText = $btnCopyAvatarUrl.html();
                $btnCopyAvatarUrl.html('<span class="fa fa-check"></span> Copied!');
                setTimeout(() => {
                    $btnCopyAvatarUrl.html(originalText);
                }, 1500);
            }).catch(err => {
                // Fallback if clipboard API fails
                console.error('Failed to copy with clipboard API, trying fallback: ', err);
                copyUsingExecCommand();
            });
        } else {
            // Fallback if clipboard API is not supported
            console.log("DEBUG: Clipboard API not supported, using execCommand.");
            copyUsingExecCommand();
        }
    });

    // Optional: Generate an initial avatar when the page loads
    // generateAvatarUrl();

    // --- End of Avatar Generator Logic ---
}); // End $(document).ready()