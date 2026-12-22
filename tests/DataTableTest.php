<?php

namespace Semeton\Kit\Tests;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Semeton\Kit\DataTable;

class DataTableTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('people', function ($t) {
            $t->id();
            $t->string('name');
            $t->string('status');
        });
        DB::table('people')->insert([
            ['name' => 'Budi', 'status' => 'active'],
            ['name' => 'Ayu', 'status' => 'intern'],
            ['name' => 'Citra', 'status' => 'left'],
        ]);
    }

    private function names(array $params): array
    {
        $response = DataTable::of(DB::table('people'))
            ->searchable(['name'])
            ->sortable(['name'])
            ->filterable(['status'])
            ->defaultSort('name')
            ->toResponse(Request::create('/', 'GET', $params));

        return array_column($response->getData(true)['data'], 'name');
    }

    public function test_search_sort_and_filter(): void
    {
        $this->assertSame(['Budi'], $this->names(['q' => 'ud']));
        $this->assertSame(['Citra', 'Budi', 'Ayu'], $this->names(['sort' => 'name', 'dir' => 'desc']));
        $this->assertSame(['Ayu'], $this->names(['filter' => ['status' => 'intern']]));
    }

    public function test_columns_outside_the_whitelist_are_ignored(): void
    {
        $this->assertSame(['Ayu', 'Budi', 'Citra'], $this->names(['sort' => 'status', 'filter' => ['name' => 'Budi']]));
    }

    public function test_array_parameters_do_not_crash(): void
    {
        foreach (['q', 'sort', 'dir', 'page', 'per_page'] as $key) {
            $this->assertNotEmpty($this->names([$key => ['a']]), $key);
        }
    }

    public function test_array_filter_matches_any_value(): void
    {
        $this->assertSame(['Ayu', 'Budi'], $this->names(['filter' => ['status' => ['active', 'intern', ['x']]]]));
    }

    public function test_select_format(): void
    {
        $data = DataTable::of(DB::table('people'))->defaultSort('name')
            ->toSelect(Request::create('/', 'GET', ['per_page' => 2]))->getData(true);

        $this->assertSame(['id' => 2, 'text' => 'Ayu'], $data['data'][0]);
        $this->assertTrue($data['meta']['has_more']);
    }
}
