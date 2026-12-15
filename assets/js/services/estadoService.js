app.service('estadoService', ['httpService', function ($httpService) {

    this.get = function () {
        return $httpService.get("/api/ufs")
    }

    this.getUnique = function ($id) {
        return $httpService.getUnique('/uf/' + $id)
    }

}]);
