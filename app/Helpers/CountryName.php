<?php

function all_country(){
    return app(\App\Services\CountryNames::class)->getAllCountry();
}

function get_country($code){
    return app(\App\Services\CountryNames::class)->getCountry($code);
}

function get_country_name($code){
    return app(\App\Services\CountryNames::class)->getCountryName($code);
}

function get_country_phone($code){
    return app(\App\Services\CountryNames::class)->getCountryPhone($code);
}
