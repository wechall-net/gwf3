#!/usr/bin/env python3
"""Format challenge.yaml files."""

import argparse
import re
import sys
from pathlib import Path

import yaml
from collections import UserString


REWRITE_USERS = (
    # 'gizmore',
    # 'livinskull',
    # 'tehron',
    # 'dloser',
    # 'noother',
    # 'space',
    # 'kalle',
    # 'nurfed',
    # 'Mawekl',
    # 'quangntenemy',
    # 'sabretooth',
    # 'kwisatz',
    # 'jjk',
    # 'dianshi',
    # 'phiber',
    # 'Mart',
    # 'monnino',
    # 'XcrackX',
)


class ChallengeDumper(yaml.SafeDumper):
    pass


class TitleString(str):  # noqa: FURB189
    __slots__ = ()


class CommentBlock(UserString):
    __slots__ = ()


def represent_title_string(dumper, value):
    return dumper.represent_scalar('tag:yaml.org,2002:str', str(value))


def represent_comment_block(dumper, value):
    return dumper.represent_scalar('tag:yaml.org,2002:str', str(value), style='|')


ChallengeDumper.add_representer(TitleString, represent_title_string)
ChallengeDumper.add_representer(CommentBlock, represent_comment_block)


def preserve_title_values(value):
    if isinstance(value, dict):
        result = {}
        for key, item in value.items():
            if key == '_comment' and isinstance(item, str):
                result[key] = CommentBlock(item)
            elif key in ('title', 'title_html') and isinstance(item, str):
                result[key] = TitleString(item)
            else:
                result[key] = preserve_title_values(item)
        return result
    if isinstance(value, list):
        return [preserve_title_values(item) for item in value]
    return value


def represent_compact_list(dumper, value):
    node = yaml.SafeDumper.represent_list(dumper, value)
    if all(isinstance(item, (str, int, float, bool)) or item is None for item in value):
        node.flow_style = True
    return node


ChallengeDumper.add_representer(list, represent_compact_list)

HTML_TAG = re.compile(
    r'<\s*/?\s*(?:a|abbr|acronym|address|applet|area|article|aside|audio|b|base|'
    r'bdi|bdo|big|blockquote|body|br|button|canvas|caption|center|cite|code|col|'
    r'colgroup|data|datalist|dd|del|details|dfn|dialog|dir|div|dl|dt|em|embed|'
    r'fieldset|figcaption|figure|font|footer|form|frame|frameset|h[1-6]|head|'
    r'header|hgroup|hr|html|i|iframe|img|input|ins|kbd|label|legend|li|link|main|'
    r'map|mark|menu|meta|meter|nav|noframes|noscript|object|ol|optgroup|option|'
    r'output|p|param|picture|pre|progress|q|rp|rt|ruby|s|samp|script|section|'
    r'select|small|source|span|strike|strong|style|sub|summary|sup|table|tbody|'
    r'td|template|textarea|tfoot|th|thead|time|title|tr|track|tt|u|ul|var|video)\b',
    re.IGNORECASE,
)


def split_semantic_line(value):
    pattern = (
        r'.*?(?:'
        r'[.!]+[ \t]*(?=\r?\n|$)'
        r'|[.!]+[ \t]+(?=[A-ZÄÖÜ])'
        r'|(?:<br\s*/?>[ \t]*)+'
        r'|$)'
    )

    lines = [line.strip() for line in re.findall(pattern, value, re.DOTALL) if line.strip()]

    result = []
    for line in lines:
        if len(line) > 120:
            result.extend(part.strip() for part in re.split(r'(?<=[a-zA-Z],)[ \t]+', line) if part.strip())
        else:
            result.append(line)

    return '\n'.join(result)


def represent_multiline_string(dumper, value):
    value = value.lstrip('\n')
    style = '|' if '\n' in value or value.count('<br/>') > 1 else None
    if value.strip():
        value = split_semantic_line(value)
    style = '|' if '\n' in value else style
    if style == '|':
        for user in REWRITE_USERS:
            if user in value:
                value = re.sub(r'\b%s\b(?!\})' % user, '{user:%s}' % user, value)
    return dumper.represent_scalar('tag:yaml.org,2002:str', value, style=style)


ChallengeDumper.add_representer(str, represent_multiline_string)


def validate_references(data):
    """Check cross-field references that JSON Schema cannot express."""
    errors = []
    if not isinstance(data, dict):
        return errors
    source_code = data.get('source_code', {})
    if not isinstance(source_code, dict):
        source_code = {}
    if 'source_default' in data:
        name = data['source_default']
        if isinstance(name, str) and name not in source_code:
            errors.append('source_default must name an entry in source_code')
        elif isinstance(name, str):
            entry = source_code[name]
            if isinstance(entry, dict) and entry.get('highlight') is False:
                errors.append('source_default must name a highlight-enabled source')
    if 'layout' in data:
        errors.append('layout is no longer supported; use boxes for extra boxes')
    translations = data.get('translations', {})
    if isinstance(translations, dict):
        for locale, entries in translations.items():
            if not isinstance(entries, dict):
                continue
            for key, value in entries.items():
                if (
                    isinstance(key, str)
                    and not key.endswith('_html')
                    and isinstance(value, str)
                    and HTML_TAG.search(value)
                ):
                    errors.append(
                        f'translations.{locale}.{key} contains HTML; rename the key to {key}_html'
                    )
    placeholders = data.get('placeholders', {})
    if isinstance(placeholders, dict):
        for key, value in placeholders.items():
            if (
                isinstance(key, str)
                and not key.endswith('_html')
                and isinstance(value, str)
                and HTML_TAG.search(value)
            ):
                errors.append(f'placeholders.{key} contains HTML; rename the key to {key}_html')
    boxes = data.get('boxes', [])
    if not isinstance(boxes, list):
        errors.append('boxes must be a list of extra box names')
    else:
        builtins = {'info', 'source', 'credits'}
        seen = set()
        for name in boxes:
            if not isinstance(name, str) or not name:
                errors.append('boxes entries must be non-empty names')
                continue
            if name in builtins:
                errors.append(f'boxes cannot redefine built-in box: {name}')
            elif name in seen:
                errors.append(f'boxes contains duplicate name: {name}')
            seen.add(name)
    return errors


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('root', nargs='?', default='www/challenge')
    parser.add_argument('--apply', action='store_true')
    parser.add_argument('--check', action='store_true', help='fail when files are not canonically formatted')
    parser.add_argument('--file', action='append', dest='files', help='check or format only this file')
    args = parser.parse_args()

    code = 0
    files = [Path(file) for file in args.files] if args.files else sorted(Path(args.root).rglob('challenge.yaml'))
    for path in files:
        try:
            original = path.read_text(encoding='utf-8')
            data = preserve_title_values(yaml.safe_load(original))
        except yaml.YAMLError as exc:
            print('ERROR', path, exc)
            code = 1
            continue

        validation_errors = validate_references(data)
        if validation_errors:
            for error in validation_errors:
                print('ERROR', path, error)
            code = 1
            continue

        formatted = yaml.dump(
            data,
            Dumper=ChallengeDumper,
            allow_unicode=True,
            default_flow_style=False,
            sort_keys=False,
            width=120,
        )
        if args.check and formatted != original:
            print('NOT FORMATTED', path)
            code = 1
        if args.apply:
            path.write_text(formatted, encoding='utf-8')
        else:
            if not args.check:
                print(path)
    if not args.apply and not args.check:
        print(f'Dry run: {len(files)} file(s). Re-run with --apply to format them.')
    return code


if __name__ == '__main__':
    sys.exit(main())
