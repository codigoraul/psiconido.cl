<?php
/**
 * Plugin Name: PsicoNido CMS
 * Description: Áreas de atención y datos de contacto autogestionables para el sitio Astro de PsicoNido. Requiere ACF PRO.
 * Version: 1.0.0
 * Author: DiseñoPaginas.cl
 * Author URI: https://diseñopaginas.cl
 * Text Domain: psiconido-cms
 */

if (!defined('ABSPATH')) exit;

/* -------------------------------------------------------------------------
 * 1. Tipo de contenido "Área de atención"
 * ---------------------------------------------------------------------- */
add_action('init', function () {
    register_post_type('area_atencion', [
        'labels' => [
            'name'               => 'Áreas de atención',
            'singular_name'      => 'Área de atención',
            'add_new'            => 'Agregar área',
            'add_new_item'       => 'Agregar área de atención',
            'edit_item'          => 'Editar área de atención',
            'all_items'          => 'Todas las áreas',
            'featured_image'     => 'Foto del área',
            'set_featured_image' => 'Elegir foto del área',
        ],
        'public'       => false,
        'show_ui'      => true,
        'show_in_menu' => true,
        'menu_position'=> 5,
        'menu_icon'    => 'dashicons-heart',
        'supports'     => ['title', 'thumbnail', 'page-attributes'],
        'show_in_rest' => false,
    ]);
});

// Columna "Orden" en el listado para que se vea en qué orden salen en la web.
add_filter('manage_area_atencion_posts_columns', function ($cols) {
    $cols['menu_order'] = 'Orden';
    return $cols;
});
add_action('manage_area_atencion_posts_custom_column', function ($col, $id) {
    if ($col === 'menu_order') echo (int) get_post_field('menu_order', $id);
}, 10, 2);
add_action('pre_get_posts', function ($q) {
    if (is_admin() && $q->is_main_query() && $q->get('post_type') === 'area_atencion' && !$q->get('orderby')) {
        $q->set('orderby', 'menu_order title');
        $q->set('order', 'ASC');
    }
});

/* -------------------------------------------------------------------------
 * 2. ACF PRO: página de opciones y campos
 * ---------------------------------------------------------------------- */
add_action('admin_notices', function () {
    if (!function_exists('acf_add_options_page')) {
        echo '<div class="notice notice-error"><p><strong>PsicoNido CMS</strong> necesita ACF PRO activo.</p></div>';
    }
});

add_action('acf/init', function () {
    if (!function_exists('acf_add_options_page')) return;

    acf_add_options_page([
        'page_title' => 'Datos de PsicoNido',
        'menu_title' => 'Datos de PsicoNido',
        'menu_slug'  => 'datos-psiconido',
        'capability' => 'edit_posts',
        'icon_url'   => 'dashicons-id',
        'position'   => 4,
        'redirect'   => false,
        'updated_message' => 'Datos guardados. La web se actualizará en unos minutos.',
    ]);

    // --- Datos del sitio -------------------------------------------------
    acf_add_local_field_group([
        'key'    => 'group_psn_datos',
        'title'  => 'Datos de contacto y ubicación',
        'location' => [[['param' => 'options_page', 'operator' => '==', 'value' => 'datos-psiconido']]],
        'fields' => [
            ['key' => 'field_psn_tab_contacto', 'label' => 'Contacto', 'type' => 'tab'],
            ['key' => 'field_psn_whatsapp', 'name' => 'whatsapp', 'label' => 'WhatsApp', 'type' => 'text', 'required' => 1,
             'instructions' => 'Con código de país, sin espacios. Ej: +56948781574', 'placeholder' => '+56948781574'],
            ['key' => 'field_psn_whatsapp_msg', 'name' => 'mensaje_whatsapp', 'label' => 'Mensaje inicial de WhatsApp', 'type' => 'text',
             'instructions' => 'Texto que aparece escrito al abrir el chat.', 'default_value' => 'Hola Andrea, me gustaría agendar una hora en PsicoNido.'],
            ['key' => 'field_psn_telefono', 'name' => 'telefono', 'label' => 'Teléfono para llamadas', 'type' => 'text',
             'instructions' => 'Déjalo vacío para usar el mismo número de WhatsApp.', 'placeholder' => '+56948781574'],
            ['key' => 'field_psn_email', 'name' => 'email', 'label' => 'Correo electrónico', 'type' => 'email', 'required' => 1],
            ['key' => 'field_psn_encuadrado', 'name' => 'encuadrado_url', 'label' => 'Enlace de agenda (Encuadrado)', 'type' => 'url',
             'instructions' => 'Si lo dejas vacío, el botón de agenda no se muestra.'],

            ['key' => 'field_psn_tab_ubicacion', 'label' => 'Ubicación', 'type' => 'tab'],
            ['key' => 'field_psn_comuna', 'name' => 'comuna', 'label' => 'Comuna de atención presencial', 'type' => 'text', 'required' => 1, 'placeholder' => 'Providencia'],
            ['key' => 'field_psn_referencia', 'name' => 'referencia', 'label' => 'Referencia', 'type' => 'text', 'required' => 1,
             'placeholder' => 'A pasos del metro Pedro de Valdivia'],
            ['key' => 'field_psn_proximamente', 'name' => 'proximamente', 'label' => 'Próximamente en', 'type' => 'text',
             'instructions' => 'Comuna donde abrirás pronto. Déjalo vacío para no mostrarlo.', 'placeholder' => 'Puente Alto'],
            ['key' => 'field_psn_direccion', 'name' => 'direccion', 'label' => 'Dirección exacta', 'type' => 'text',
             'instructions' => 'Opcional. Si la completas, se muestra en Contacto.'],
            ['key' => 'field_psn_ciudad', 'name' => 'ciudad', 'label' => 'Ciudad', 'type' => 'text',
             'instructions' => 'Opcional. Se usa en los títulos para Google (ej: Santiago).'],
            ['key' => 'field_psn_mapa', 'name' => 'mapa_url', 'label' => 'Mapa de Google (URL de inserción)', 'type' => 'url',
             'instructions' => 'En Google Maps: Compartir → Insertar un mapa → copia solo la URL que está dentro de src="...".'],

            ['key' => 'field_psn_tab_redes', 'label' => 'Redes', 'type' => 'tab'],
            ['key' => 'field_psn_instagram', 'name' => 'instagram', 'label' => 'Instagram', 'type' => 'url',
             'instructions' => 'URL completa del perfil. Vacío = no se muestra.'],
        ],
    ]);

    // --- Campos de cada Área de atención ---------------------------------
    acf_add_local_field_group([
        'key'    => 'group_psn_area',
        'title'  => 'Contenido del área',
        'location' => [[['param' => 'post_type', 'operator' => '==', 'value' => 'area_atencion']]],
        'position' => 'acf_after_title',
        'fields' => [
            ['key' => 'field_psn_area_short', 'name' => 'resumen', 'label' => 'Resumen', 'type' => 'textarea', 'rows' => 2, 'required' => 1,
             'instructions' => 'Una frase corta. Se muestra en la portada.'],
            ['key' => 'field_psn_area_long', 'name' => 'descripcion', 'label' => 'Descripción', 'type' => 'textarea', 'rows' => 4, 'required' => 1,
             'instructions' => 'Texto completo. Se muestra en la página Áreas de atención.'],
            ['key' => 'field_psn_area_topics', 'name' => 'temas', 'label' => 'Temas que atiende', 'type' => 'textarea', 'rows' => 8,
             'instructions' => 'Un tema por línea.'],
            ['key' => 'field_psn_area_icon', 'name' => 'icono', 'label' => 'Ícono', 'type' => 'select', 'default_value' => 'heart',
             'choices' => [
                 'sprout' => 'Brote (niños / crecimiento)', 'users' => 'Personas (familia)', 'user' => 'Persona',
                 'clipboard' => 'Portapapeles (evaluación)', 'heart' => 'Corazón', 'shield' => 'Escudo',
                 'chat' => 'Conversación', 'graduation' => 'Birrete', 'calendar' => 'Calendario', 'video' => 'Video',
             ]],
        ],
    ]);
});

/* -------------------------------------------------------------------------
 * 3. API para Astro: /wp-json/psiconido/v1/site y /areas
 * ---------------------------------------------------------------------- */
add_action('rest_api_init', function () {
    register_rest_route('psiconido/v1', '/site', [
        'methods'  => 'GET',
        'permission_callback' => '__return_true',
        'callback' => function () {
            $o = fn($name) => (string) (function_exists('get_field') ? (get_field($name, 'option') ?? '') : '');
            return [
                'phone'                  => $o('whatsapp'),
                'phoneCall'              => $o('telefono'),
                'email'                  => $o('email'),
                'whatsappMessage'        => $o('mensaje_whatsapp'),
                'encuadradoUrl'          => $o('encuadrado_url'),
                'presencialComuna'       => $o('comuna'),
                'presencialReferencia'   => $o('referencia'),
                'presencialProximamente' => $o('proximamente'),
                'address'                => $o('direccion'),
                'city'                   => $o('ciudad'),
                'mapEmbedUrl'            => $o('mapa_url'),
                'instagram'              => $o('instagram'),
            ];
        },
    ]);

    register_rest_route('psiconido/v1', '/areas', [
        'methods'  => 'GET',
        'permission_callback' => '__return_true',
        'callback' => function () {
            $posts = get_posts([
                'post_type'   => 'area_atencion',
                'post_status' => 'publish',
                'numberposts' => -1,
                'orderby'     => ['menu_order' => 'ASC', 'title' => 'ASC'],
            ]);
            return array_map(function ($p) {
                $f = fn($name) => (string) (function_exists('get_field') ? (get_field($name, $p->ID) ?? '') : '');
                $topics = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $f('temas')))));
                return [
                    'slug'   => $p->post_name,
                    'title'  => get_the_title($p),
                    'icon'   => $f('icono') ?: 'heart',
                    'image'  => get_the_post_thumbnail_url($p, 'large') ?: '',
                    'short'  => $f('resumen'),
                    'long'   => $f('descripcion'),
                    'topics' => $topics,
                ];
            }, $posts);
        },
    ]);
});

/* -------------------------------------------------------------------------
 * 4. Reconstruir la web al guardar (GitHub Actions, repository_dispatch)
 *    En wp-config.php:
 *      define('PSICONIDO_GH_REPO',  'codigoraul/psiconido.cl');
 *      define('PSICONIDO_GH_TOKEN', 'github_pat_...');
 * ---------------------------------------------------------------------- */
function psiconido_trigger_rebuild() {
    static $sent = false;
    if ($sent || !defined('PSICONIDO_GH_TOKEN') || !defined('PSICONIDO_GH_REPO')) return;
    $sent = true;
    wp_remote_post('https://api.github.com/repos/' . PSICONIDO_GH_REPO . '/dispatches', [
        'timeout'  => 5,
        'blocking' => false,
        'headers'  => [
            'Authorization' => 'Bearer ' . PSICONIDO_GH_TOKEN,
            'Accept'        => 'application/vnd.github+json',
            'User-Agent'    => 'psiconido-cms',
        ],
        'body' => wp_json_encode(['event_type' => 'wordpress-update']),
    ]);
}

// Guardar "Datos de PsicoNido" o un Área de atención.
add_action('acf/save_post', function ($post_id) {
    if ($post_id === 'options' || get_post_type($post_id) === 'area_atencion') {
        if (is_numeric($post_id) && (wp_is_post_revision($post_id) || wp_is_post_autosave($post_id))) return;
        psiconido_trigger_rebuild();
    }
}, 20);

// Publicar, despublicar, enviar a la papelera o borrar un área.
add_action('transition_post_status', function ($new, $old, $post) {
    if ($post->post_type === 'area_atencion' && $new !== $old && ($new === 'publish' || $old === 'publish')) {
        psiconido_trigger_rebuild();
    }
}, 10, 3);
add_action('before_delete_post', function ($id) {
    if (get_post_type($id) === 'area_atencion' && get_post_status($id) === 'publish') psiconido_trigger_rebuild();
});
