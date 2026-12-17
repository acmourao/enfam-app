app.service('usuarioService', ['httpService', function ($httpService) {

    this.getAll = function () {
        return $httpService.getAll("/usuarios")
    }

    this.get = function ($id) {
        return $httpService.get('/usuario/' + $id)
    }

    this.save = function ($req) {
        try {
            $httpService.save('/usuario/save', $req);
            return "registro gravado com sucesso!";
        }
        catch (e) {
            console.error(e);
            return e;
        }
    }

}]);
