module.exports = {
    context: __dirname + '/public',
    name: 'enfam-App',
    mode: 'production',
    entry: {
        app: [
            './js/services/httpService.js',
            './js/services/usuarioService.js',
            './js/services/estadoService.js',
            './js/services/cadastroService.js',
            './js/controllers/mainController.js',
            './js/controllers/usuarioController.js',
            './js/modules/directives.js',
            './js/modules/filters.js'
        ]
    },
    output: {
        path: __dirname + '/public/js/vendor',
        filename: 'bundle.js'
    },
    plugins: [
    ]
};
