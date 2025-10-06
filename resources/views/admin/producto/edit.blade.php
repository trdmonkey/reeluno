@extends('brackets/admin-ui::admin.layout.default')

@section('title', __('Editar Producto'))

@section('body')

    <div class="container-xl">
        <div class="card">

            <producto-form
                :action="'{{ url('admin/productos/' . $producto->id) }}'"
                :data="{{ $producto->toJson() }}"
                :put="true"
                v-cloak
                inline-template>

                <form class="form-horizontal form-edit" method="post" @submit.prevent="onSubmit" :action="this.action">

                    @csrf
                    @method('PUT')

                    @include('admin.producto.components.form-elements')

                    <div class="form-group row">
                        <div class="col-md-9 col-xl-8 offset-md-2">
                            <button type="submit" class="btn btn-primary">
                                {{ __('Actualizar') }}
                            </button>
                        </div>
                    </div>

                </form>

            </producto-form>

        </div>
    </div>

@endsection
