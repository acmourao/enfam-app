app.service('cadastroService', ['usuarioService', 'estadoService', function ($usuarioService, $estadoService) {

    this.getUsuarios = function () {
        return $usuarioService.getAll();
    }

    this.getUsuario = function ($id) {
        return $usuarioService.get($id);
    }
    this.getEstados = function () {
        return $estadoService.getAll();
    }

    this.getEstado = function ($id) {
        return $estadoService.get($id);
    }

    this.saveUsuario = function ($req) {
        return $usuarioService.save($req);
    }

}]);
