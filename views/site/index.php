<?php

/* @var $this yii\web\View */

$this->title = 'Сервис коротких ссылок';
?>
<div class="site-index">
    <div class="body-content">
        <h1 class="text-center">Сервис коротких ссылок</h1>
        <p class="text-center">Введите URL для создания короткой ссылки и QR-кода</p>

        <form id="url-form">
            <div class="form-group">
                <label for="url-input">URL адрес:</label>
                <input type="url" class="form-control" id="url-input" name="url" placeholder="https://example.com" required>
            </div>
            <div class="form-group text-center">
                <button type="submit" class="btn btn-primary btn-lg">OK</button>
            </div>
        </form>

        <div id="error-container"></div>
        <div id="result-container"></div>
    </div>
</div>
