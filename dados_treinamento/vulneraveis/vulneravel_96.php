<?php
    $username = $_POST['user'];
    $password = $_POST['pass'];
    $ds = ldap_connect("ldap.example.com");
    // Vulnerable: $username directly in LDAP filter string
    $filter = "(uid=" . $username . ")";
    $search = ldap_search($ds, "ou=users,dc=example,dc=com", $filter);
    // If $username is "*)(uid=*))(|(uid=*", it can change the query
    ?>