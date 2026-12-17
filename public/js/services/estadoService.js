app.service('estadoService', ['httpService', function ($httpService) {

    this.getAll = function () {
        return $httpService.getAll("/ufs")
    }

    this.get = function ($id) {
        return $httpService.get('/uf/' + $id)
    }

}]);
