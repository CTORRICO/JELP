const db = require('./conexion_bd');

exports.verClases = (req, res) => {
  const usuario = req.session.usuario;

  if (usuario.rol === 'estudiante') {
    db.query(
      `SELECT c.* 
       FROM clases c
       JOIN inscripciones i ON c.id = i.clase_id
       WHERE i.usuario_id = ?`,
      [usuario.id],
      (err, resultados) => {
        if (err) throw err;
        res.json(resultados);
      }
    );
  } else {
    db.query('SELECT * FROM clases', (err, resultados) => {
      if (err) throw err;
      res.json(resultados);
    });
  }
};
