app.service('usuarioService', ['httpService', function ($httpService) {

    this.get = function () {
        return $httpService.get("/api/usuarios")
    }

    this.getUnique = function ($id) {
        return $httpService.getUnique('/usuario/' + $id)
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
