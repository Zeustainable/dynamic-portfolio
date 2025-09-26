function copyURL(url) {
    navigator.clipboard.writeText(url).then(function() {
        showToast('info', 'Copied!', 'The URL has been copied.');
    }).catch(function(error) {
        showToast('error', 'Error!', 'The URL failed to copy.');
    });
}