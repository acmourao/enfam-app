app.controller('usuarioController', ['$scope', 'cadastroService', function ($scope, cadastroService) {

    $scope.usuarios = [];
    $scope.ufs = [];
    $scope.usuario = null;

    $scope.init = function () {
        $scope.msg = null;
        $scope.usuarios = cadastroService.getUsuarios();
    }

    $scope.buscarUserById = function ($id) {
        $scope.msg = null;
        // if ($id != 0) {
            $scope.usuario = cadastroService.getUsuario($id);
        // }
        console.log($scope.usuario);
        $scope.ufs = cadastroService.getEstados();
    }

    $scope.editarUsuario = function ($id) {
        window.location.assign('/editar_usuario/' + $id);
    }

    $scope.salvarUsuario = function () {
        $scope.msg = (cadastroService.saveUsuario($scope.usuario));
        appInfo($scope.msg);
        //document.getElementById("closeModalButton").click();
        //window.location.replace("/listar_usuarios");
    }

}]);
