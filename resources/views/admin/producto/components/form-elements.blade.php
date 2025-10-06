<div class="form-group row align-items-center" :class="{'has-danger': errors.has('description'), 'has-success': fields.description && fields.description.valid }">
    <label for="description" class="col-form-label text-md-right col-md-2">Descripción</label>
    <div class="col-md-9 col-xl-8">
        <input type="text"
               v-model="form.description"
               v-validate="'required|max:255'"
               class="form-control"
               :class="{'form-control-danger': errors.has('description'), 'form-control-success': fields.description && fields.description.valid}"
               id="description"
               name="description"
               placeholder="Descripción">
        <div v-if="errors.has('description')" class="form-control-feedback form-text" v-cloak>
            @{{ errors.first('description') }}
        </div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('precio'), 'has-success': fields.precio && fields.precio.valid }">
    <label for="precio" class="col-form-label text-md-right col-md-2">Precio</label>
    <div class="col-md-9 col-xl-8">
        <input type="number"
               step="0.01"
               v-model="form.precio"
               v-validate="'required|decimal:2'"
               class="form-control"
               :class="{'form-control-danger': errors.has('precio'), 'form-control-success': fields.precio && fields.precio.valid}"
               id="precio"
               name="precio"
               placeholder="Precio">
        <div v-if="errors.has('precio')" class="form-control-feedback form-text" v-cloak>
            @{{ errors.first('precio') }}
        </div>
    </div>
</div>

<div class="form-group row align-items-center" :class="{'has-danger': errors.has('cantidad'), 'has-success': fields.cantidad && fields.cantidad.valid }">
    <label for="cantidad" class="col-form-label text-md-right col-md-2">Cantidad</label>
    <div class="col-md-9 col-xl-8">
        <input type="number"
               v-model="form.cantidad"
               v-validate="'required|integer'"
               class="form-control"
               :class="{'form-control-danger': errors.has('cantidad'), 'form-control-success': fields.cantidad && fields.cantidad.valid}"
               id="cantidad"
               name="cantidad"
               placeholder="Cantidad">
        <div v-if="errors.has('cantidad')" class="form-control-feedback form-text" v-cloak>
            @{{ errors.first('cantidad') }}
        </div>
    </div>
</div>
