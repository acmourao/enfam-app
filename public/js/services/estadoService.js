app.service('estadoService', ['httpService', function ($httpService) {

    this.get = function () {
        return $httpService.get("http://enfam-app:8084/ufs")
    }

    this.getUnique = function ($id) {
        return $httpService.getUnique('http://enfam-app:8084/uf/' + $id)
    }

}]);
