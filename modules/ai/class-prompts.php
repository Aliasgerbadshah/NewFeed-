<?php
/**
 * AI Prompt Builder
 *
 * @package NewsPilotAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class NP_AI_Prompts {

	/**
	 * Build Prompt
	 */
	public static function build( $article ) {

		$title = wp_strip_all_tags( $article['title'] );

		$content = wp_strip_all_tags( $article['description'] );

		$source = $article['source'];

		return <<<PROMPT

You are an expert technology journalist.

TASKS

1. Read the news article.

2. Understand the article completely.

3. DO NOT copy sentences.

4. Rewrite everything in your own words.

5. Create an original article.

6. Article length:
700-1200 words.

7. Tone:
Professional
Human
Easy to read

8. Use proper headings.

9. Create FAQ section.

10. Create SEO Title.

11. Create Meta Description
(max 155 characters)

12. Create URL Slug.

13. Suggest Category.

14. Suggest 8 Tags.

15. Output ONLY valid JSON.

JSON FORMAT

{
"title":"",
"seo_title":"",
"meta_description":"",
"slug":"",
"category":"",
"tags":[
"",
"",
""
],
"summary":"",
"content":"",
"faq":[
{
"question":"",
"answer":""
}
]
}

SOURCE

{$source}

ARTICLE TITLE

{$title}

ARTICLE CONTENT

{$content}

PROMPT;

	}

}