<?php
if (!defined('ABSPATH')) exit;

// VC Map First
add_action('vc_before_init', function () {
    vc_map(array(
        'name'        => 'Contact Form',
        'base'        => 'mypixellab_contact_form',
        'category'    => 'MyPixelLab Elements',
        'icon'        => get_template_directory_uri() . '/assets/images/icons/elelemnt-icon.svg',
        'description' => 'Contact Form',
        'params'      => array(
            array(
                'type'        => 'textfield',
                'heading'     => 'Form Receiver Email',
                'param_name'  => 'form_receiver',
                'description' => 'Email address to receive submissions.',
            ),
            array(
                'type'        => 'textfield',
                'heading'     => 'Email Subject',
                'param_name'  => 'form_subject',
                'value'       => 'New Contact Form Submission'
            ),
            array(
                'type'        => 'textfield',
                'heading'     => 'Form Title',
                'param_name'  => 'form_title',
                'value'       => 'Contact Us'
            ),
            array(
                'type'        => 'checkbox',
                'heading'     => 'Required Fields',
                'param_name'  => 'required_fields',
                'description' => 'Select which fields are required.',
                'value'       => array(
                    'Name'    => 'name',
                    'Phone'   => 'phone',
                    'Email'   => 'email',
                    'Subject' => 'subject',
                    'Message' => 'message',
                ),
            ),
            array(
                'type'        => 'textfield',
                'heading'     => 'Name Placeholder',
                'param_name'  => 'name_label',
                'value'       => 'Name'
            ),
            array(
                'type'        => 'textfield',
                'heading'     => 'Phone Number Placeholder',
                'param_name'  => 'phone_label',
                'value'       => 'Phone Number'
            ),
            array(
                'type'        => 'textfield',
                'heading'     => 'Email Placeholder',
                'param_name'  => 'email_label',
                'value'       => 'Email'
            ),
            array(
                'type'        => 'textfield',
                'heading'     => 'Message Placeholder',
                'param_name'  => 'message_label',
                'value'       => 'Your Message'
            ),
            array(
                'type'        => 'textfield',
                'heading'     => 'Subject Options (comma-separated)',
                'param_name'  => 'subject_options',
                'value'       => 'Support,Sales,Feedback',
            ),
        )
    ));
});

// Shortcode Output
function mypixellab_contact_form_shortcode($atts) {
    $atts = shortcode_atts(array(
        'form_receiver'     => '',
        'form_subject'      => 'New Contact Form Submission',
        'form_title'        => 'Contact Us',
        'required_fields'   => '',
        'name_label'        => 'Name',
        'phone_label'       => 'Phone Number',
        'email_label'       => 'Email',
        'message_label'     => 'Your Message',
        'subject_options'   => 'Support,Sales,Feedback',
    ), $atts, 'mypixellab_contact_form');

    $subjects = array_map('trim', explode(',', $atts['subject_options']));
    $required = is_array($atts['required_fields'])
        ? $atts['required_fields']
        : explode(',', $atts['required_fields']);

    ob_start(); ?>
    <div class="container mypixellab-contact-form-wrapper">

      <?php if (!empty($atts['form_title'])) : ?>
        <h3 class="text-center mb-4" style="margin-bottom: 40px;"><?php echo esc_html($atts['form_title']); ?></h3>
      <?php endif; ?>

      <form class="mypixellab-contact-form" method="post">
        <input type="hidden" name="form_receiver" value="<?php echo esc_attr($atts['form_receiver']); ?>">
        <input type="hidden" name="form_subject" value="<?php echo esc_attr($atts['form_subject']); ?>">

        <!-- Row 1 -->
        <div class="form-row two-column">
          <div class="form-col">
            <input type="text" name="name" placeholder="<?php echo esc_attr($atts['name_label']); ?>" <?php echo in_array('name', $required) ? 'required' : ''; ?>>
          </div>
          <div class="form-col">
            <input type="tel" name="phone" placeholder="<?php echo esc_attr($atts['phone_label']); ?>" <?php echo in_array('phone', $required) ? 'required' : ''; ?>>
          </div>
        </div>

        <!-- Row 2 -->
        <div class="form-row two-column">
          <div class="form-col">
            <input type="email" name="email" placeholder="<?php echo esc_attr($atts['email_label']); ?>" <?php echo in_array('email', $required) ? 'required' : ''; ?>>
          </div>
          <div class="form-col">
            <select name="subject" <?php echo in_array('subject', $required) ? 'required' : ''; ?>>
              <option value="">Select Subject</option>
              <?php foreach ($subjects as $subject): ?>
                <option value="<?php echo esc_attr($subject); ?>"><?php echo esc_html($subject); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <!-- Row 3 -->
        <div class="form-row">
          <div class="form-col">
            <textarea name="message" placeholder="<?php echo esc_attr($atts['message_label']); ?>" <?php echo in_array('message', $required) ? 'required' : ''; ?>></textarea>
          </div>
        </div>

        <!-- Submit Button -->
        <div class="form-row">
          <button type="submit">Send</button>
        </div>
      </form>

      <div class="form-response"></div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('mypixellab_contact_form', 'mypixellab_contact_form_shortcode');
