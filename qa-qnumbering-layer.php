<?php

class qa_html_theme_layer extends qa_html_theme_base {

	protected $qNumber = 1;

	/**
	 * Centralized check for whether question numbering should run on the current page.
	 */
	protected function should_number_questions()
	{
		// Easily expand to other list templates later (e.g., 'unanswered', 'tag', 'qa')
		$allowed_templates = array('questions');

		return in_array($this->template, $allowed_templates, true);
	}

	public function head_css()
	{
		qa_html_theme_base::head_css();

		if ($this->should_number_questions()) {
			$this->output('
				<link rel="preload" as="style" href="'.QA_HTML_THEME_LAYER_URLTOROOT.'css/qnumbering.min.css?v=1" onload="this.onload=null;this.rel=\'stylesheet\'">
				<noscript><link rel="stylesheet" href="'.QA_HTML_THEME_LAYER_URLTOROOT.'css/qnumbering.min.css?v=1"></noscript>
			');
		}
	}

	public function q_list_items($q_items)
	{
		if ($this->should_number_questions()) {
			$start = isset($_GET['start']) ? (int)$_GET['start'] : 0;
			$this->qNumber = $start + 1;

			foreach ($q_items as $q_item) {
				$this->q_list_item($q_item);
				$this->qNumber++;
			}
		} else {
			qa_html_theme_base::q_list_items($q_items);
		}
	}

	protected function q_number_output()
	{
		if (!$this->should_number_questions()) {
			return '';
		}

		$qNumber = $this->qNumber;
		$tooltip = qa_html(qa_opt('qnumbering_plugin_tooltip')) . ' ' . $qNumber;

		if (qa_opt('qnumbering_native_tooltip')) {
			return '
				<span class="qa-question-list-count">
					<span class="q-number-data" title="'.$tooltip.'">#'.$qNumber.'</span>
				</span>
			';
		}

		return '
			<span class="qa-question-list-count">
				<span class="q-number-data">#'.$qNumber.'</span>
				<span class="q-number-pad" style="display:none;">'.$tooltip.'</span>
			</span>
		';
	}

	public function q_item_title($q_item)
	{
		// Check "should_number_questions()" before calling "q_number_output()" so it skips building the string altogether.
		if ($this->should_number_questions()) {
			$number_html = $this->q_number_output();

			if (!empty($number_html)) {
				$q_item['title'] = $number_html . '<span class="qa-qnumbering-title">' . $q_item['title'] . '</span>';
			}
		}

		qa_html_theme_base::q_item_title($q_item);
	}

	public function post_meta($post, $class, $prefix = null, $separator = '<br/>')
	{
		qa_html_theme_base::post_meta($post, $class, $prefix, $separator);
		if (!defined('DONUT_THEME_BASE_DIR')) {
			$this->view_count_numbering($post);
		}
	}

	protected function view_count_numbering($post)
	{
		if (!empty($post['views'])) {
			$this->output('<span class="qa-q-item-meta">');
			if (defined('DONUT_THEME_BASE_DIR')) {
				$this->output(' | <i class="fa fa-eye"></i>');
			}
			$this->output_split(@$post['views'], 'q-item-view');
			$this->output('</span>');
		}
	}

}
