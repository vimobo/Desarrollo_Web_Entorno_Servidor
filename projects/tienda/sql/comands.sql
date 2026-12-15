show tables;
SELECT * from productos as p
inner JOIN categorias as c on c.id = p.categoria_id;