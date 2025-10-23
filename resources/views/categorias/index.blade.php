<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white dark:bg-gray-800 shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main>
                <!-- Tabla de categorias -->
                {{-- desde aqui --}}
                <div class="py-3">
                    <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
                        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-sm">
                            <div id="categoriesTable" class="px-1.5 py-6 text-gray-900 dark:text-gray-100">
                                <div class="flex">
                                    <div class="flex items-center w-[2rem]">
                                        {{-- BOTON DE LA IZQUIERDA --}}
                                        <div id="botonDesplazarIzquierda" class="flex items-center">
                                            <button class="flex items-center p-2 h-9 font-bold mr-2 rounded-md bg-zinc-300 hover:bg-zinc-200 dark:bg-blue-900 dark:hover:bg-blue-800">«</button>
                                        </div>
                                    </div>
                                    <div class="w-full">
                                        <div class="flex justify-between rounded-sm px-4 py-3 mb-2 text-left bg-gray-200 dark:bg-gray-900 text-xs font-medium uppercase tracking-wider">
                                            <div class="flex items-center">
                                                Elegir Categoria
                                            </div>
                                        </div>
                                        <div class="bg-gray-100 dark:bg-gray-700 shadow-md h-[13.80rem] w-full flex">
                                            
                                            {{-- PRIMERA COLUMNA --}}
                                            <div id="columna1" class="bar flex flex-col overflow-auto w-1/3 break-words">
                                                @foreach ($categoriesNn as $categorie)
                                                    <button data-value="{{$categorie->global_identifier}}" data-column="1" class="categorieButton px-2 py-0.5 hover:bg-sky-600 hover:text-gray-100 dark:hover:text-gray-900 text-sm text-left flex">
                                                        {{$categorie->nombre}}
                                                    </button>
                                                @endforeach
                                            </div>
        
                                            {{-- SEGUNDA COLUMNA --}}
                                            <div id="columna2" class="bar flex flex-col overflow-auto w-1/3 break-words bg-gray-50 dark:bg-gray-600">
        
                                            </div>
        
                                            {{-- TERCERA COLUMNA --}}
                                            <div id="columna3" class="bar flex flex-col overflow-auto w-1/3 break-words">
        
                                            </div>
        
                                            {{-- CUARTA COLUMNA --}}
                                            <div id="columna4" class="bar flex flex-col overflow-auto w-1/3 break-words bg-gray-50 dark:bg-gray-600">
        
                                            </div>
                                            
                                        </div>
                                    </div>
                                    <div class="flex items-center w-[2rem]">
                                        {{-- BOTON DE LA DERECHA --}}
                                        <div id="botonDesplazarDerecha" class="flex items-center">
                                            <button class="flex items-center p-2 h-9 font-bold ml-2 rounded-md bg-zinc-300 hover:bg-zinc-200 dark:bg-blue-900 dark:hover:bg-blue-800">»</button>
                                        </div>
                                    </div>
                                </div>
                                
                                
                            </div>
                        </div>
                    </div>
                </div>
                {{-- hasta aqui --}}
                {{-- BOTON DE ACEPTAR --}}
                <div id="codigo">
                    
                </div>

                {{-- EL CODIGO DEL SUBINDICE FINAL ES "data.data[0].cod" --}}
                
                {{-- PARA REFERENCIA ESTO ES LO QUE APARECE AL HACER CLICK A UN ELEMENTO QUE NO TIENE MAS SUBINDICES DENTRO DEL DIV CON ID=CODIGO --}}
                {{-- <div class="flex justify-center max-w-[14rem] mx-auto rounded-sm px-4 py-3 bg-gray-200 dark:bg-gray-800 text-xs font-medium uppercase tracking-wider">
                    <div class="flex justify-between rounded-sm px-4 py-3 text-left bg-gray-300 dark:bg-gray-900 text-xs font-medium uppercase tracking-wider">
                        <div class="flex items-center">
                            <button id="copiar" onclick="copiarTexto()" class="bg-gray-400 p-0.5 mr-1 rounded-sm flex items-center hover:bg-sky-600 hover:text-gray-100 dark:hover:text-gray-900">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"><path d="M19.4 20H9.6a.6.6 0 0 1-.6-.6V9.6a.6.6 0 0 1 .6-.6h9.8a.6.6 0 0 1 .6.6v9.8a.6.6 0 0 1-.6.6"/><path d="M15 9V4.6a.6.6 0 0 0-.6-.6H4.6a.6.6 0 0 0-.6.6v9.8a.6.6 0 0 0 .6.6H9"/></g></svg>
                                codigo
                            </button>
                        </div>
                        <input class="copy-code dark:text-black dark:bg-slate-300 rounded-sm w-[5rem]" type="text" name="codigo" value="+data.data[0].cod+" disabled>
                    </div>
                </div> --}}
            </main>
        </div>
        {{-- styles de la barra de desplazamiento(mover despues a archivo propio de ser necesario) --}}
        <style>
            .bar::-webkit-scrollbar {
                width: 10px;
            }
            .bar::-webkit-scrollbar-thumb {
                background: gray;
                border-radius: 3px;
            }
            .bar::-webkit-scrollbar-thumb:hover {
                background: darkgray;
            }
        </style>
        {{-- scripts de la tabla --}}
        <script>
            //CONDICIONES INICIALES
            columna4.classList.add('hidden');
            botonDesplazarIzquierda.classList.add('hidden');
            botonDesplazarDerecha.classList.add('hidden');
            // LLAMADA AJAX
            // OBTENER EL CONTENEDOR DE TODOS LOS BOTONES
            const buttons = document.getElementById('categoriesTable');

            buttons.addEventListener('click', function(event) {
                // SI SU CLASE CONTIENE LA CLASE DEL BOTON
                if (event.target.classList.contains('categorieButton')) {
                    //OBTENER EL VALOR DEL BOTON
                    const buttonValue = event.target.dataset.value;
                    //OBTENER LA COLUMNA DEL BOTON
                    const columnValue = event.target.dataset.column;
                    //AJAX
                    fetch('/categories-ajax',{
                        method:'post',
                        body:JSON.stringify({
                            value : buttonValue,
                            column : columnValue
                        }),
                        headers: {
                            "Content-Type" : "application/json",
                            "X-Requested-With" : "XMLHttpRequest",
                            "X-CSRF-Token" : document.head.querySelector("[name~=csrf-token][content]").content
                        }
                    })
                        .then(response =>{
                            return response.json()
                        })
                        .then(data => {
                            //VERIFICAR SI EL AJAX FUNCIONA CORRECTAMENTE
                            // console.log(data)
                            //CONTENIDO A ACTUALIZAR
                            let html = ""
                            //CONTENIDO DEL CODIGO FINAL
                            let code = ""
                            if (data.success) {
                                //LISTA A AGREGAR
                                for(let i in data.data){
                                    html += "<button data-value="+data.data[i].global_identifier+" data-column="+data.column+" class=\"categorieButton px-2 py-0.5 hover:bg-sky-600 hover:text-gray-100 dark:hover:text-gray-900 text-sm text-left\">"+data.data[i].nombre+"</button>"
                                }
                                //AGREGA LA LISTA A LA RESPECTIVA
                                if (data.column == 2) {
                                    //DESPUES DE HACER CLICK A LA PRIMERA COLUMNA
                                    columna3.innerHTML = '';
                                    botonDesplazarDerecha.classList.add('hidden');
                                    columna4.classList.add('hidden');
                                    columna2.innerHTML = html;
                                } else if (data.column == 3) {
                                    //DESPUES DE HACER CLICK A LA SEGUNDA COLUMNA
                                    columna4.classList.add('hidden');
                                    columna1.classList.remove('hidden');
                                    botonDesplazarIzquierda.classList.add('hidden');
                                    botonDesplazarDerecha.classList.add('hidden');
                                    columna4.innerHTML = '';
                                    columna3.innerHTML = html;
                                } else if (data.column == 4) {
                                    //DESPUES DE HACER CLICK A LA TERCERA COLUMNA
                                    if (data.last != true) {
                                        columna4.innerHTML = html;
                                        columna1.classList.add('hidden');
                                        botonDesplazarDerecha.classList.add('hidden');
                                        columna4.classList.remove('hidden');
                                        botonDesplazarIzquierda.classList.remove('hidden');
                                    } else {
                                        //SI EL ULYIMA INDICE ES EN LA TERCERA COLUMNA
                                        columna4.classList.add('hidden');
                                        columna1.classList.remove('hidden');
                                    }
                                }
                                //CUANDO YA NO HAY MAS LISTAS POR AGREGAR
                                if (data.last == true) {
                                    code += "<div class=\"flex justify-center max-w-[14rem] mx-auto rounded-sm px-4 py-3 bg-gray-200 dark:bg-gray-800 text-xs font-medium uppercase tracking-wider\"><div class=\"flex justify-between rounded-sm px-4 py-3 text-left bg-gray-300 dark:bg-gray-900 text-xs font-medium uppercase tracking-wider\"><div class=\"flex items-center\"><button id=\"copiar\" onclick=\"copiarTexto()\" class=\"bg-gray-400 p-0.5 mr-1 rounded-sm flex items-center hover:bg-sky-600 hover:text-gray-100 dark:hover:text-gray-900\"><svg xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\"><g fill=\"none\" stroke=\"currentColor\" stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"1.5\"><path d=\"M19.4 20H9.6a.6.6 0 0 1-.6-.6V9.6a.6.6 0 0 1 .6-.6h9.8a.6.6 0 0 1 .6.6v9.8a.6.6 0 0 1-.6.6\"/><path d=\"M15 9V4.6a.6.6 0 0 0-.6-.6H4.6a.6.6 0 0 0-.6.6v9.8a.6.6 0 0 0 .6.6H9\"/></g></svg>codigo</button></div><input class=\"copy-code dark:text-black dark:bg-slate-300 rounded-sm w-[5rem]\" type=\"text\" name=\"codigo\" value="+data.data[0].cod+" disabled></div></div>"
                                    codigo.innerHTML = code;
                                }
                            }else{
                                html = ""
                                columna2.innerHTML = html;
                                columna3.innerHTML = html;
                                columna4.innerHTML = html;
                                columna4.classList.add('hidden');
                            }
                        })
                        .catch(error => console.error('Error:', error));
                }
            });
            //BOTONES DE LOS COSTADOS
            // HACIA LA IZQUIERDA
            botonDesplazarIzquierda.addEventListener('click', function(){
                columna1.classList.remove('hidden');
                columna4.classList.add('hidden');
                botonDesplazarIzquierda.classList.add('hidden');
                botonDesplazarDerecha.classList.remove('hidden');
            });
            //HACIA LA DERECHA
            botonDesplazarDerecha.addEventListener('click', function(){
                columna1.classList.add('hidden');
                columna4.classList.remove('hidden');
                botonDesplazarIzquierda.classList.remove('hidden');
                botonDesplazarDerecha.classList.add('hidden');
            });
            //FUNCION COPIAR AL PORTAPAPELES
            // CAMBIAR SI NO ES NECESARIO QUE SE COPIE EN EL PORTAPAPELES!!!
            function copiarTexto(){
                let texto = codigo.querySelector('.copy-code').getAttribute('value');
                if (texto != '') {
                    navigator.clipboard.writeText(texto);
                    //CAMBIAR EL COLOR DEL BOTON COPIAR AL HACER CLICK POR UNOS SEGUNDOS
                    copiar.classList.remove('bg-gray-400');
                    copiar.classList.add('bg-green-400');
                    copiar.classList.remove('hover:bg-sky-600');
                    copiar.classList.add('hover:bg-green-300');
                    setTimeout(() => {
                        copiar.classList.remove('bg-green-400');
                        copiar.classList.add('bg-gray-400');
                        copiar.classList.remove('hover:bg-green-300');
                        copiar.classList.add('hover:bg-sky-600');
                    }, 2000);
                }
            }
        </script>
    </body>
</html>
