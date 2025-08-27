module.exports = function(rolesPermitidos) {
  return function(req, res, next) {
    if (!rolesPermitidos.includes(req.session.usuario.rol)) {
      return res.status(403).send('No tienes permiso para esta acción');
    }
    next();
  };
};
