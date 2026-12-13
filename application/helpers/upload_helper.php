<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('do_upload_with_thumbnail')) {
    function do_upload_with_thumbnail($field_name, $upload_path, $thumb_path = '', $thumb_width = 250, $thumb_height = 250, $allowed_types = 'gif|jpg|jpeg|png', $max_size = 2400, $max_width = 2024, $max_height = 2024)
    {
        $CI =& get_instance();

        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0755, true);
        }
        if (!empty($thumb_path) && !is_dir($thumb_path)) {
            mkdir($thumb_path, 0755, true);
        }

        $config['upload_path']   = $upload_path;
        $config['allowed_types'] = $allowed_types;
        $config['max_size']      = $max_size;
        $config['max_width']     = $max_width;
        $config['max_height']    = $max_height;

        $CI->load->library('upload', $config);

        if (!$CI->upload->do_upload($field_name)) {
            return array('error' => $CI->upload->display_errors());
        }

        $upload_data = $CI->upload->data();

        if (!empty($thumb_path)) {
            $thumb_config['image_library'] = 'gd2';
            $thumb_config['source_image']  = $upload_path . $upload_data['file_name'];
            $thumb_config['new_image']     = $thumb_path;
            $thumb_config['create_thumb']  = TRUE;
            $thumb_config['maintain_ratio']= TRUE;
            $thumb_config['width']         = $thumb_width;
            $thumb_config['height']        = $thumb_height;
            $thumb_config['thumb_marker']  = '';

            $CI->load->library('image_lib', $thumb_config);
            $CI->image_lib->resize();
            $CI->image_lib->clear();
        }

        return array('file_name' => $upload_data['file_name']);
    }
}
