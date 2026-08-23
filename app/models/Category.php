<?php
class Category { public static function all(): array { return Database::connect()->query('SELECT * FROM categories ORDER BY name')->fetchAll(); } public static function create(string $name,string $icon='◈'):void{$s=Database::connect()->prepare('INSERT INTO categories(name,icon) VALUES(?,?)');$s->execute([$name,$icon]);} }
