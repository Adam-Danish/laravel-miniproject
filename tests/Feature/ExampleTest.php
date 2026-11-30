<?php

test('home redirects to menu', function () {
    $this->get('/')->assertRedirect('/menu');
});
