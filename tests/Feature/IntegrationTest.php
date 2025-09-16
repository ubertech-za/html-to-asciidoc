<?php

declare(strict_types=1);

describe('HTML to AsciiDoc Integration Tests', function () {
    
    it('converts a simple blog post structure', function () {
        $html = '
            <article>
                <h1>My Blog Post</h1>
                <p>This is an introduction paragraph with <strong>bold text</strong> and <em>italic text</em>.</p>
                <h2>Section 1</h2>
                <p>Here is some content with a <a href="https://example.com">link to example</a>.</p>
                <ul>
                    <li>First bullet point</li>
                    <li>Second bullet point</li>
                    <li>Third bullet point</li>
                </ul>
                <h2>Code Example</h2>
                <p>Here is some inline <code>code</code> and a code block:</p>
                <pre>function hello() {
    return "Hello World";
}</pre>
            </article>
        ';
        
        $converter = createConverter();
        $result = $converter->convert($html);
        
        expect($result)->toContain('= My Blog Post');
        expect($result)->toContain('This is an introduction paragraph with *bold text* and _italic text_.');
        expect($result)->toContain('== Section 1');
        expect($result)->toContain('https://example.com[link to example]');
        expect($result)->toContain('* First bullet point');
        expect($result)->toContain('* Second bullet point');
        expect($result)->toContain('* Third bullet point');
        expect($result)->toContain('Here is some inline `code` and a code block:');
        expect($result)->toContain('----');
        expect($result)->toContain('function hello() {');
        expect($result)->toContain('return "Hello World";');
    });

    it('converts nested lists correctly', function () {
        $html = '
            <ul>
                <li>Top level item 1</li>
                <li>Top level item 2
                    <ul>
                        <li>Nested item 1</li>
                        <li>Nested item 2</li>
                    </ul>
                </li>
                <li>Top level item 3</li>
            </ul>
        ';
        
        $converter = createConverter();
        $result = $converter->convert($html);
        
        expect($result)->toContain('* Top level item 1');
        expect($result)->toContain('* Top level item 2');
        expect($result)->toContain('* Nested item 1');
        expect($result)->toContain('* Nested item 2');
        expect($result)->toContain('* Top level item 3');
    });

    it('converts mixed ordered and unordered lists', function () {
        $html = '
            <h3>Mixed Lists</h3>
            <ol>
                <li>First ordered item</li>
                <li>Second ordered item</li>
            </ol>
            <ul>
                <li>First unordered item</li>
                <li>Second unordered item</li>
            </ul>
        ';
        
        $converter = createConverter();
        $result = $converter->convert($html);
        
        expect($result)->toContain('=== Mixed Lists');
        expect($result)->toContain('. First ordered item');
        expect($result)->toContain('. Second ordered item');
        expect($result)->toContain('* First unordered item');
        expect($result)->toContain('* Second unordered item');
    });

    it('converts complex document with all elements', function () {
        $html = '
            <!DOCTYPE html>
            <html>
            <head>
                <title>Test Document</title>
            </head>
            <body>
                <h1>Main Title</h1>
                <p>Introduction paragraph with <strong>bold</strong>, <em>italic</em>, and <code>inline code</code>.</p>
                
                <h2>Links and Images</h2>
                <p>Visit our <a href="https://example.com">website</a> or email us at <a href="mailto:test@example.com">test@example.com</a>.</p>
                <img src="/images/logo.png" alt="Company Logo">
                
                <h2>Lists</h2>
                <ul>
                    <li>Unordered item 1</li>
                    <li>Unordered item 2</li>
                </ul>
                
                <ol>
                    <li>Ordered item 1</li>
                    <li>Ordered item 2</li>
                </ol>
                
                <h2>Code</h2>
                <p>Inline <code>code example</code> and block code:</p>
                <pre>#!/bin/bash
echo "Hello World"
exit 0</pre>
                
                <h2>Quotes</h2>
                <blockquote>
                    <p>This is a quoted paragraph.</p>
                    <p>This is another quoted paragraph.</p>
                </blockquote>
                
                <hr>
                
                <h2>Conclusion</h2>
                <p>Final paragraph with line<br>break.</p>
            </body>
            </html>
        ';
        
        $converter = createConverter();
        $result = $converter->convert($html);
        
        // Check headers
        expect($result)->toContain('= Main Title');
        expect($result)->toContain('== Links and Images');
        expect($result)->toContain('== Lists');
        expect($result)->toContain('== Code');
        expect($result)->toContain('== Quotes');
        expect($result)->toContain('== Conclusion');
        
        // Check emphasis
        expect($result)->toContain('*bold*');
        expect($result)->toContain('_italic_');
        
        // Check links
        expect($result)->toContain('https://example.com[website]');
        expect($result)->toContain('mailto:test@example.com[test@example.com]');
        
        // Check image
        expect($result)->toContain('image::/images/logo.png[Company Logo]');
        
        // Check lists
        expect($result)->toContain('* Unordered item 1');
        expect($result)->toContain('. Ordered item 1');
        
        // Check code
        expect($result)->toContain('`code example`');
        expect($result)->toContain('----');
        expect($result)->toContain('#!/bin/bash');
        
        // Check blockquote
        expect($result)->toContain('> This is a quoted paragraph.');
        
        // Check horizontal rule
        expect($result)->toContain("'''");
        
        // Check line break
        expect($result)->toContain(' +');
    });

    it('handles empty and whitespace-only elements', function () {
        $html = '
            <div>
                <p></p>
                <p>   </p>
                <p>Content</p>
                <h1></h1>
                <h2>   </h2>
                <h3>Actual Header</h3>
            </div>
        ';
        
        $converter = createConverter();
        $result = $converter->convert($html);
        
        expect($result)->toContain('Content');
        expect($result)->toContain('=== Actual Header');
        // Empty elements should not produce excessive whitespace
        expect($result)->not->toMatch('/\n{4,}/'); // No more than 3 consecutive newlines
    });

    it('preserves content inside pre and code blocks', function () {
        $html = '
            <div>
                <p>Outside code block</p>
                <pre><code>
&lt;html&gt;
  &lt;body&gt;
    &lt;p&gt;This HTML should not be converted&lt;/p&gt;
  &lt;/body&gt;
&lt;/html&gt;
                </code></pre>
                <p>After code block</p>
            </div>
        ';
        
        $converter = createConverter();
        $result = $converter->convert($html);
        
        expect($result)->toContain('Outside code block');
        expect($result)->toContain('After code block');
        expect($result)->toContain('<html>');
        expect($result)->toContain('<body>');
        expect($result)->toContain('<p>This HTML should not be converted</p>');
        // The raw text should also appear since it's the content of the HTML tags
        expect($result)->toContain('This HTML should not be converted');
    });

    it('handles malformed HTML gracefully', function () {
        $html = '<p>Unclosed paragraph<div>Nested improperly<span>More nesting</p></div></span>';
        
        $converter = createConverter();
        $result = $converter->convert($html);
        
        // Should not throw an exception and should produce some reasonable output
        expect($result)->toBeString();
        expect($result)->toContain('Unclosed paragraph');
        expect($result)->toContain('Nested improperly');
        expect($result)->toContain('More nesting');
    });
});