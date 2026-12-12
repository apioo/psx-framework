<?php
/*
 * PSX is an open source PHP framework to develop RESTful APIs.
 * For the current version and information visit <https://phpsx.org>
 *
 * Copyright (c) Christoph Kappestein <christoph.kappestein@gmail.com>
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *     http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */

namespace PSX\Framework\Tests\Loader;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use PSX\Framework\Loader\PathMatcher;

/**
 * PathMatcherTest
 *
 * @author  Christoph Kappestein <christoph.kappestein@gmail.com>
 * @license http://www.apache.org/licenses/LICENSE-2.0
 * @link    https://phpsx.org
 */
class PathMatcherTest extends TestCase
{
    public function testMatch()
    {
        $this->assertMatchTrue('', '');
        $this->assertMatchTrue('', '/');
        $this->assertMatchTrue('foo', 'foo');
        $this->assertMatchTrue('foo', '/foo');
        $this->assertMatchTrue('/foo', 'foo');
        $this->assertMatchTrue('/foo', '/foo');
        $this->assertMatchTrue('/foo/', '/foo/');
        $this->assertMatchTrue('/foo/blub', '/foo/:bar');
        $this->assertMatchTrue('/foo/test', '/foo/:bar');
        $this->assertMatchFalse('/foo', '/foo/:bar');
        $this->assertMatchFalse('/foo/', '/foo/:bar');
        $this->assertMatchTrue('/foo/12', '/foo/$foo<[0-9]+>');
        $this->assertMatchFalse('/foo/test', '/foo/$foo<[0-9]+>');
        $this->assertMatchTrue('/file', '/file/*files');
        $this->assertMatchTrue('/file/', '/file/*files');
        $this->assertMatchTrue('/file/foo', '/file/*files');
        $this->assertMatchTrue('/file/foo/bar', '/file/*files');
        $this->assertMatchTrue('/file/foo/bar/foo.html', '/file/*files');
    }

    #[DataProvider('wildcardProvider')]
    public function testMatchWildcardParameter(string $srcPath, string $expected)
    {
        $parameters = [];
        $pathMatcher = new PathMatcher($srcPath);

        $this->assertTrue($pathMatcher->match('/panico/*path', $parameters));
        $this->assertSame($expected, $parameters['path']);
    }

    public static function wildcardProvider(): array
    {
        return [
            ['/panico/usuario.php', 'usuario.php'],
            ['/panico/mock/config.php', 'mock/config.php'],
            ['/panico/posiciones/index.php', 'posiciones/index.php'],
            ['/panico/index.php', 'index.php'],
            ['/panico/index.php/posiciones', 'index.php/posiciones'],
            ['/panico/posiciones/index%2Ephp', 'posiciones/index%2Ephp'],
            // a trailing slash is not part of the parameter
            ['/panico/posiciones/', 'posiciones'],
        ];
    }

    protected function assertMatchTrue($srcPath, $destPath)
    {
        $pathMatcher = new PathMatcher($srcPath);
        $result = $pathMatcher->match($destPath);

        $this->assertTrue($result);
    }

    protected function assertMatchFalse($srcPath, $destPath)
    {
        $pathMatcher = new PathMatcher($srcPath);
        $result = $pathMatcher->match($destPath);

        $this->assertFalse($result);
    }
}
