Sistema de control de préstamos de equipo

Proyecto integrador de Taller de Base de Datos 2026.
Hecho por Cristopher Amaro Granero.

De qué trata

El departamento de Soporte y Servicios Tecnológicos presta laptops, proyectores, kits de electrónica y otros equipos al personal de la institución. Hasta ahora lo controlaban a mano y con archivos de Excel, y eso les ha causado problemas: equipos que aparecen disponibles cuando en realidad siguen prestados, devoluciones que no se anotan, o laptops en mantenimiento que alguien termina prestando porque nadie avisó.

La idea de este proyecto es hacer una aplicación web sencilla donde se registren los equipos, las personas que los piden y cada préstamo con su devolución, para que siempre se sepa qué está disponible, quién tiene cada cosa y qué préstamos ya se pasaron de la fecha.

Se va a desarrollar con Linux, Apache, PHP 8 y MariaDB, y la interfaz con HTML, CSS y algo de JavaScript.

Avance 1: la base de datos

En esta primera parte solo está la estructura de la base de datos. El script está en la carpeta sql, en el archivo base_datos.sql, y crea la base prestamos_equipo con sus tablas, llaves y relaciones.

Diagrama

![Diagrama E-R](docs/diagrama_er.png)

Las tablas

Para sacar las tablas leí la solicitud del departamento y fui separando las cosas de las que había que guardar información. Quedaron seis.

La tabla departamento guarda las áreas de la institución. La hice aparte para no escribir el nombre del área a mano en cada persona y evitar que quede "Sistemas", "sistemas" y "SISTEMAS" como si fueran distintos. Por la misma razón hice la tabla categoria, que guarda el tipo de equipo, como laptop o proyector.

La tabla usuario es para los encargados que van a usar el sistema. Tiene un rol que puede ser Administrador o Consulta, porque el departamento pide que no todos puedan modificar la información. La contraseña se guarda como hash y no en texto normal.

La tabla solicitante guarda a las personas que piden equipo. Se identifican con su número institucional, que no se puede repetir.

La tabla equipo guarda cada equipo físico. Lo importante aquí es el número de inventario, que es único, porque pueden tener cinco laptops del mismo modelo y tienen que poder distinguirse.

La tabla prestamo es la principal. Guarda qué equipo se prestó, a quién, quién lo entregó, cuándo y para cuándo debe regresar. También guarda los datos de la devolución.

Cómo se relacionan

Un departamento tiene varios solicitantes y una categoría tiene varios equipos. Un equipo puede tener muchos préstamos con el tiempo, aunque solo uno activo a la vez, y un solicitante también puede tener muchos préstamos. La tabla usuario se relaciona dos veces con prestamo, una con el encargado que entregó el equipo y otra con el que lo recibió de vuelta.

Todas las llaves foráneas tienen ON DELETE RESTRICT, así no se puede borrar, por ejemplo, un solicitante que ya tiene préstamos registrados.

Algunas cosas que decidí y por qué

La devolución no tiene su propia tabla. Lo pensé, pero cada préstamo solo puede tener una devolución, así que la metí como columnas en prestamo: la fecha real de devolución, quién la recibió y en qué condición llegó. Si la fecha real de devolución está vacía quiere decir que el préstamo sigue activo, y eso me va a facilitar las consultas de préstamos activos y vencidos.

Los equipos no se borran. El departamento pidió no perder el historial aunque un equipo deje de usarse, por eso en vez de borrarlo el equipo se marca con estado Baja.

El estado y la condición son dos cosas distintas. El estado dice si el equipo está Disponible, Prestado, en Mantenimiento o dado de Baja, y la condición dice cómo está físicamente, que puede ser Bueno, Regular o Dañado. Al principio quería usar un solo campo, pero se mezclaban dos ideas diferentes.

Lo que más me costó resolver fue evitar que un equipo se preste dos veces. Agregué una columna calculada, equipo_activo, que tiene el id del equipo mientras el préstamo está activo y se vuelve NULL cuando se devuelve. Le puse UNIQUE, y como UNIQUE sí permite varios NULL, puede haber muchos préstamos ya devueltos del mismo equipo pero nunca dos activos. Así, aunque dos encargados intenten prestar el mismo proyector casi al mismo tiempo, la base de datos rechaza el segundo.

También agregué validaciones con CHECK. La fecha prevista de devolución no puede ser antes del préstamo, y si se registra la devolución tienen que venir los tres datos juntos (fecha, quién recibió y condición) para que no quede una devolución a medias.

Cómo crear la base de datos

En phpMyAdmin se puede ir a la pestaña Importar, elegir el archivo base_datos.sql de la carpeta sql y darle Continuar. También se puede desde la terminal con el comando mysql -u root -p < sql/base_datos.sql. Lo probé en MariaDB 10.4 con XAMPP.

Cómo está organizado el repo

En la carpeta sql van los scripts de la base de datos y en la carpeta docs el diagrama y la documentación.

Lo que falta

Todavía falta el frontend, el backend en PHP y la entrega final, que va a llevar los datos de prueba, el procedimiento almacenado, la función, el trigger y el manual de instalación.
