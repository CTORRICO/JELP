const mysql = require('mysql2');

const conexion = mysql.createPool({
  host: 'localhost',
  user: 'root',
  password: '',
  database: 'bd_colegio'
});

module.exports = conexion;
