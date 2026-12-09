<?php

test('the home page redirects to the task list', function () {
    $response = $this->get('/');

    $response->assertRedirect('/tasks');
});
