<?php

class qa_qnumbering_admin {

	function allow_template($template)
	{
		return ($template != 'admin');
	}

	function option_default($option)
	{
		switch ($option) {
			case 'qnumbering_plugin_tooltip':
				return 'Question number:';
			case 'qnumbering_native_tooltip':
				return false;
			default:
				return null;
		}
	}

	function admin_form(&$qa_content)
	{
		$ok = null;

		if (qa_clicked('qnumbering_save')) {
			qa_opt('qnumbering_native_tooltip', (bool)qa_post_text('qnumbering_native_tooltip'));
			qa_opt('qnumbering_plugin_tooltip', qa_post_text('qnumbering_plugin_tooltip'));
			$ok = qa_lang('admin/options_saved');
		} elseif (qa_clicked('qnumbering_reset')) {
			qa_opt('qnumbering_native_tooltip', (bool)$this->option_default('qnumbering_native_tooltip'));
			qa_opt('qnumbering_plugin_tooltip', $this->option_default('qnumbering_plugin_tooltip'));
			$ok = qa_lang('admin/options_reset');
		}

		$fields = array();

		$fields[] = array(
			'label' => 'Native tooltip',
			'note' => 'Show browser native tooltip instead of custom tooltip to minimize excessive DOM elements',
			'type' => 'checkbox',
			'value' => qa_opt('qnumbering_native_tooltip'),
			'tags' => 'name="qnumbering_native_tooltip"',
		);

		$fields[] = array(
			'type' => 'blank',
		);

		$fields[] = array(
			'label' => 'Informational text when hovering the number',
			'type' => 'text',
			'value' => qa_opt('qnumbering_plugin_tooltip'),
			'tags' => 'name="qnumbering_plugin_tooltip"',
		);

		return array(
			'ok' => $ok,
			'fields' => $fields,
			'buttons' => array(
				array(
					'label' => qa_lang_html('main/save_button'),
					'tags' => 'name="qnumbering_save"',
				),
				array(
					'label' => qa_lang_html('admin/reset_options_button'),
					'tags' => 'name="qnumbering_reset"',
				),
			),
		);
	}
}