<?php

function validateInput($data) {
    return isset($data) && !empty(trim($data));
}
