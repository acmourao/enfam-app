app.service('usuarioService', ['httpService', function ($httpService) {

    this.get = function () {
        return $httpService.get("http://enfam-app:8084/usuarios")
    }

    this.getUnique = function ($id) {
        return $httpService.getUnique('http://enfam-app:8084/usuario/' + $id)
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
