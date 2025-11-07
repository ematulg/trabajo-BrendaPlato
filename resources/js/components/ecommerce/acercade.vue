<template>
    <div>
        <navBar :logo="imgLogo" :cantidad_producto="cant_producto" ref="compNavBar"></navBar>
        <section class="hero-about">
            <h1>Acerca de Nosotros</h1>
        </section>

        <!-- About Us Section -->
        <section class="section-about">
            <div class="container">
                <h2 class="text-center mb-5"><b>¿Quiénes Somos?</b></h2>
                <div class="row">
                    <div class="col-md-6">
                        <h3>Misión</h3>
                        <p>
                            Ofrecer a nuestros valiosos clientes una amplia gama de productos de salud y 
                            bienestar de alta calidad a precios accesibles. Nuestra dedicación es ser un 
                            faro de confianza para la comunidad, proporcionando soluciones de salud genuinas 
                            y mejorando la calidad de vida de quienes confían en nosotros.
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h3>Visión</h3>
                        <p>
                            Ser la principal fuente de salud y bienestar en nuestra comunidad, contribuyendo a 
                            mejorar la calidad de vida de las personas mediante productos y servicios de alta 
                            calidad. Buscamos expandir nuestra presencia y ser un faro confiable en temas de 
                            salud y bienestar.
                        </p>
                    </div>
                </div>
                <div class="row mt-5">
                    <div class="col-md-12">
                        <h3>Historia</h3>
                        <p>
                            Fundada en [Año de Fundación], nuestra farmacia ha crecido desde un pequeño 
                            establecimiento local hasta convertirse en un referente en la comunidad. A lo 
                            largo de los años, hemos mantenido nuestro compromiso con la calidad, la 
                            accesibilidad y el servicio al cliente, adaptándonos a las necesidades cambiantes 
                            de nuestros clientes y del mercado.
                        </p>
                    </div>
                    <div class="col-md-6 mt-5">
                        <h3>Valores</h3>
                        <ul>
                            <li><b>Compromiso:</b> Con la salud y bienestar de nuestros clientes.</li>
                            <li><b>Confianza:</b> Productos y servicios confiables.</li>
                            <li><b>Calidad:</b> con los productos.</li>
                            <li><b>Ética profesional:</b> con los estándares de salud.</li>
                            <li><b>Cuidado y amabilidad:</b> con los productos y nuestros clientes.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
        <Footer></Footer>
    </div>
</template>
<script>
import navBar from './subcomponents/navBar.vue'
import Footer from './subcomponents/footer.vue'
import { useCarritoStore } from '../../store/carrito';
export default {
    name: 'acercadeVue',
    components:{
        navBar,
        Footer,
    },
    data() {
        return {
            imgLogo: "/images/image.png",
            imgSuccess: '/images/verificar.png',
            store: null,
            cant_producto: 0,
            dialogCompra: false,
        }
    },
    methods: {
    },
    mounted() {
    },
    created(){
        this.store = useCarritoStore();
        this.store.obtenerProductos();
        this.cant_producto = this.store.productos.length;
    }
}
</script>

<style scoped>
.hero-about {
    height: 300px;
    background-image: url('/images/doctors.jpg');
    /* Reutiliza la imagen del hero */
    background-repeat: no-repeat;
    background-size: cover;
    background-position: center;
    display: flex;
    align-items: center;
    justify-content: center;
}

.hero-about h1 {
    color: white;
    font-size: 3rem;
}

.section-about {
    padding: 50px 0;
}
</style>