$(document).ready(function() {
    $('#url-form').on('submit', function(e) {
        e.preventDefault();
        
        var url = $('#url-input').val().trim();
        var $resultContainer = $('#result-container');
        var $errorContainer = $('#error-container');
        
        // Очистка предыдущих результатов
        $resultContainer.html('');
        $errorContainer.html('');
        
        if (!url) {
            $errorContainer.html('<div class="alert alert-danger">Пожалуйста, введите URL</div>');
            return;
        }
        
        // Показываем индикатор загрузки
        $resultContainer.html('<div class="loading"><div class="spinner-border" role="status"><span class="sr-only">Загрузка...</span></div><p>Проверка URL...</p></div>');
        
        $.ajax({
            url: '/site/create-short-link',
            type: 'POST',
            data: {
                url: url,
                _csrf: $('meta[name=csrf-token]').attr('content')
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    var html = '<div class="alert alert-success">Ссылка успешно создана!</div>';
                    html += '<div id="qr-code-container"><img src="' + response.qrCode + '" alt="QR Code"></div>';
                    html += '<div id="short-link"><strong>Короткая ссылка:</strong><br><a href="' + response.shortUrl + '" target="_blank">' + response.shortUrl + '</a></div>';
                    $resultContainer.html(html);
                } else {
                    $errorContainer.html('<div class="alert alert-danger">' + response.message + '</div>');
                    $resultContainer.html('');
                }
            },
            error: function(xhr) {
                var message = 'Произошла ошибка при создании короткой ссылки';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }
                $errorContainer.html('<div class="alert alert-danger">' + message + '</div>');
                $resultContainer.html('');
            }
        });
    });
});
