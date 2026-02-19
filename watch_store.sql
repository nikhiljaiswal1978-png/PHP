create database if not exists watch_store;
use watch_store;

create table if not exists users (
    id int auto_increment primary key,
    username varchar(100) not null,
    email varchar(150) not null unique,
    password varchar(255) not null,
    created_at timestamp default current_timestamp
);

create table if not exists products (
    id int auto_increment primary key,
    pname varchar(200) not null,
    price decimal(10,2) not null,
    quantity int not null,
    created_at timestamp default current_timestamp
);

insert into users (username, email, password) values
('admin', 'admin@watchstore.com', 'admin123'),
('nikhil', 'nikhil@example.com', 'password123');

insert into products (pname, price, quantity) values
('rolex submariner', 7500.00, 5),
('casio g-shock', 150.00, 20),
('fossil grant', 200.00, 10),
('omega speedmaster', 5000.00, 3);
