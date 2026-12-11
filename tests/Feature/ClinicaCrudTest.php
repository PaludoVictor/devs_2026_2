<?php

namespace Tests\Feature;

use App\Charts\AplicacoesPorVacinaChart;
use App\Models\Atendimento;
use App\Models\HistoricoVacina;
use App\Models\Pet;
use App\Models\Prontuario;
use App\Models\User;
use App\Models\Vacina;
use App\Models\Veterinario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ClinicaCrudTest extends TestCase
{
    use RefreshDatabase;

    private Veterinario $veterinario;

    protected function setUp(): void
    {
        parent::setUp();

        $this->veterinario = Veterinario::factory()->create();
        $this->actingAs($this->veterinario->user);
    }

    private function prontuarioData(Atendimento $atendimento): array
    {
        return [
            'atendimento_id' => $atendimento->id,
            'sintomas' => 'Coceira na pele',
            'diagnostico' => 'Dermatite',
            'prescricao' => 'Retornar para avaliação',
        ];
    }

    private function aplicacaoData(Pet $pet, Vacina $vacina): array
    {
        return [
            'pet_id' => $pet->id,
            'vacina_lote' => $vacina->lote,
            'veterinario_id' => $this->veterinario->id,
            'data_aplicacao' => today()->subDay()->toDateString(),
            'proxima_dose' => today()->addYear()->toDateString(),
        ];
    }

    public function test_vacina_crud_and_search_use_lote_as_primary_key(): void
    {
        $dados = ['lote' => 'LT-2026-A', 'nome' => 'Antirrábica', 'fabricante' => 'Fabricante A'];
        $this->post(route('vacina.store'), $dados)->assertRedirect(route('vacina.index'));
        $this->assertDatabaseHas('vacina', $dados);
        $this->get(route('vacina.index'))->assertOk()->assertSee('Antirrábica');
        $this->get(route('vacina.edit', $dados['lote']))->assertOk()->assertSee('Fabricante A');

        Vacina::factory()->create(['nome' => 'Vacina sem correspondência']);
        $this->post(route('vacina.search'), ['tipo' => 'fabricante', 'valor' => 'Fabricante A'])
            ->assertOk()->assertViewHas('dados', fn ($dados) => $dados->count() === 1);

        $dados['nome'] = 'Antirrábica atualizada';
        $this->put(route('vacina.update', $dados['lote']), $dados)->assertRedirect(route('vacina.index'));
        $this->assertDatabaseHas('vacina', $dados);
        $this->delete(route('vacina.destroy', $dados['lote']))->assertRedirect(route('vacina.index'));
        $this->assertDatabaseMissing('vacina', ['lote' => $dados['lote']]);
    }

    public function test_vacina_rejects_duplicate_lote_and_changes_to_primary_key(): void
    {
        $vacina = Vacina::factory()->create();
        $dados = $vacina->only('lote', 'nome', 'fabricante');
        $this->post(route('vacina.store'), $dados)->assertSessionHasErrors('lote');
        $dados['lote'] = 'OUTRO-LOTE';
        $this->put(route('vacina.update', $vacina->lote), $dados)->assertSessionHasErrors('lote');
        $this->assertDatabaseHas('vacina', ['lote' => $vacina->lote]);
        $this->assertDatabaseMissing('vacina', ['lote' => 'OUTRO-LOTE']);
        $this->post(route('vacina.store'), [])->assertSessionHasErrors(['lote', 'nome', 'fabricante']);
    }

    public function test_lote_zero_can_be_edited_and_searched(): void
    {
        Vacina::factory()->create(['lote' => '0', 'nome' => 'Vacina zero']);
        Vacina::factory()->create(['lote' => 'ABC', 'nome' => 'Outra vacina']);
        $this->get(route('vacina.edit', '0'))->assertOk()->assertSee('Editar Vacina')->assertSee('name="_method" value="PUT"', false);
        $this->post(route('vacina.search'), ['tipo' => 'lote', 'valor' => '0'])
            ->assertOk()->assertViewHas('dados', fn ($dados) => $dados->count() === 1 && $dados->first()->lote === '0');
    }

    public function test_atendimento_crud_search_and_related_names(): void
    {
        $pet = Pet::factory()->create(['nome' => 'Pet da consulta']);
        $dados = ['pet_id' => $pet->id, 'veterinario_id' => $this->veterinario->id, 'data_atendimento' => '2026-12-05 09:30:00'];
        $this->get(route('atendimento.create', ['pet_id' => $pet->id]))->assertOk()->assertSee($pet->nome)->assertSee($this->veterinario->nome);
        $this->post(route('atendimento.store'), $dados)->assertRedirect(route('atendimento.index'));
        $atendimento = Atendimento::sole();
        $this->get(route('atendimento.index'))->assertOk()->assertSee($pet->nome)->assertSee('Criar prontuário');
        $this->post(route('atendimento.search'), ['tipo' => 'pet', 'valor' => 'da consulta'])
            ->assertOk()->assertViewHas('dados', fn ($dados) => $dados->count() === 1);
        $this->get(route('atendimento.edit', $atendimento))->assertOk();
        $dados['data_atendimento'] = '2026-12-05 10:30:00';
        $this->put(route('atendimento.update', $atendimento), $dados)->assertRedirect(route('atendimento.index'));
        $this->assertDatabaseHas('atendimento', $dados);
        $this->delete(route('atendimento.destroy', $atendimento))->assertRedirect(route('atendimento.index'));
        $this->assertModelMissing($atendimento);
    }

    public function test_atendimento_requires_existing_relations_and_valid_date(): void
    {
        $this->post(route('atendimento.store'), [
            'pet_id' => 99999,
            'veterinario_id' => 99999,
            'data_atendimento' => 'invalida',
        ])->assertSessionHasErrors(['pet_id', 'veterinario_id', 'data_atendimento']);
        $this->assertDatabaseCount('atendimento', 0);
    }

    public function test_prontuario_image_is_shown_preserved_replaced_and_deleted(): void
    {
        Storage::fake('public');
        $atendimento = Atendimento::factory()->create();
        $dados = $this->prontuarioData($atendimento);
        $this->post(route('prontuario.store'), $dados + ['imagem' => UploadedFile::fake()->image('exame.png')])
            ->assertRedirect(route('prontuario.index'));
        $prontuario = Prontuario::sole();
        $imagemOriginal = $prontuario->imagem;
        Storage::disk('public')->assertExists($imagemOriginal);
        $this->get(route('prontuario.index'))->assertOk()->assertSee('storage/'.$imagemOriginal);
        $this->get(route('prontuario.edit', $prontuario))->assertOk()->assertSee('storage/'.$imagemOriginal);

        $dados['diagnostico'] = 'Diagnóstico revisado';
        $this->put(route('prontuario.update', $prontuario), $dados + ['imagem' => null])->assertRedirect(route('prontuario.index'));
        $this->assertSame($imagemOriginal, $prontuario->fresh()->imagem);
        Storage::disk('public')->assertExists($imagemOriginal);
        $this->assertDatabaseHas('prontuario', ['id' => $prontuario->id, 'diagnostico' => 'Diagnóstico revisado']);

        $this->put(route('prontuario.update', $prontuario), $dados + ['imagem' => UploadedFile::fake()->image('exame-novo.jpg')])
            ->assertRedirect(route('prontuario.index'));
        $imagemNova = $prontuario->fresh()->imagem;
        Storage::disk('public')->assertMissing($imagemOriginal);
        Storage::disk('public')->assertExists($imagemNova);
        $this->delete(route('prontuario.destroy', $prontuario))->assertRedirect(route('prontuario.index'));
        Storage::disk('public')->assertMissing($imagemNova);
        $this->assertModelMissing($prontuario);
        $this->assertModelExists($atendimento);
    }

    public function test_prontuario_enforces_one_per_atendimento_and_protects_atendimento_deletion(): void
    {
        $prontuario = Prontuario::factory()->create();
        $dados = $this->prontuarioData($prontuario->atendimento);
        $this->post(route('prontuario.store'), $dados)->assertSessionHasErrors('atendimento_id');
        $this->put(route('prontuario.update', $prontuario), $dados)->assertRedirect(route('prontuario.index'));
        $this->get(route('prontuario.create'))->assertOk()
            ->assertViewHas('atendimentos', fn ($dados) => $dados->doesntContain('id', $prontuario->atendimento_id));
        $this->delete(route('atendimento.destroy', $prontuario->atendimento_id))->assertSessionHas('error');
        $this->assertModelExists($prontuario->atendimento);
    }

    public function test_prontuario_cannot_be_moved_to_an_atendimento_that_already_has_one(): void
    {
        $primeiro = Prontuario::factory()->create();
        $segundo = Prontuario::factory()->create();
        $this->put(route('prontuario.update', $primeiro), $this->prontuarioData($segundo->atendimento))
            ->assertSessionHasErrors('atendimento_id');
        $this->assertSame($primeiro->atendimento_id, $primeiro->fresh()->atendimento_id);
    }

    public function test_prontuario_requires_clinical_fields_and_valid_image(): void
    {
        Storage::fake('public');
        $atendimento = Atendimento::factory()->create();
        $this->post(route('prontuario.store'), [])->assertSessionHasErrors(['atendimento_id', 'sintomas', 'diagnostico', 'prescricao']);
        $this->post(route('prontuario.store'), $this->prontuarioData($atendimento) + ['imagem' => UploadedFile::fake()->create('exame.pdf', 10)])
            ->assertSessionHasErrors('imagem');
        $this->post(route('prontuario.store'), $this->prontuarioData($atendimento) + ['imagem' => UploadedFile::fake()->image('grande.png')->size(2049)])
            ->assertSessionHasErrors('imagem');
        $this->assertDatabaseCount('prontuario', 0);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_prontuario_search_uses_selected_type_and_text(): void
    {
        $primeiro = Prontuario::factory()->create(['diagnostico' => 'Dermatite']);
        Prontuario::factory()->create(['sintomas' => 'Dermatite', 'diagnostico' => 'Otite']);
        $this->post(route('prontuario.search'), ['tipo' => 'diagnostico', 'valor' => 'Dermatite'])
            ->assertOk()->assertViewHas('dados', fn ($dados) => $dados->count() === 1 && $dados->first()->id === $primeiro->id);
        $this->get(route('prontuario.create', ['atendimento_id' => Atendimento::factory()->create()->id]))->assertOk();
    }

    public function test_historico_crud_and_many_to_many_allow_individual_repeat_doses(): void
    {
        $pet = Pet::factory()->create();
        $vacina = Vacina::factory()->create();
        $dados = $this->aplicacaoData($pet, $vacina);
        $this->get(route('historico-vacinas.create', ['pet_id' => $pet->id, 'vacina_lote' => $vacina->lote]))
            ->assertOk()->assertSee($pet->nome)->assertSee($vacina->nome)->assertSee($this->veterinario->nome);
        $this->post(route('historico-vacinas.store'), $dados)->assertRedirect(route('historico-vacinas.index'));
        $primeira = HistoricoVacina::sole();
        $this->post(route('historico-vacinas.store'), $dados)->assertRedirect(route('historico-vacinas.index'));
        $segunda = HistoricoVacina::orderByDesc('id')->first();
        $this->assertCount(2, $pet->vacinas);
        $this->assertCount(2, $vacina->pets);
        $this->assertNotSame($pet->vacinas[0]->pivot->id, $pet->vacinas[1]->pivot->id);
        $this->get(route('historico-vacinas.index'))->assertOk()->assertSee($vacina->nome)->assertSee($pet->cliente->name);
        $this->get(route('historico-vacinas.edit', $primeira))->assertOk();

        $dados['proxima_dose'] = null;
        $this->put(route('historico-vacinas.update', $primeira), $dados)->assertRedirect(route('historico-vacinas.index'));
        $this->assertNull($primeira->fresh()->proxima_dose);
        $this->assertNotNull($segunda->fresh()->proxima_dose);
        $this->delete(route('historico-vacinas.destroy', $primeira))->assertRedirect(route('historico-vacinas.index'));
        $this->assertModelExists($segunda);
        $this->assertModelExists($pet);
        $this->assertModelExists($vacina);
        $this->assertSame(1, $pet->vacinas()->count());
    }

    public function test_historico_rejects_missing_relations_future_application_and_invalid_next_dose(): void
    {
        $this->post(route('historico-vacinas.store'), [])->assertSessionHasErrors(['pet_id', 'vacina_lote', 'veterinario_id', 'data_aplicacao']);
        $this->post(route('historico-vacinas.store'), [
            'pet_id' => 99999, 'vacina_lote' => 'INEXISTENTE', 'veterinario_id' => 99999,
            'data_aplicacao' => today()->toDateString(),
        ])->assertSessionHasErrors(['pet_id', 'vacina_lote', 'veterinario_id']);
        $dados = $this->aplicacaoData(Pet::factory()->create(), Vacina::factory()->create());
        $this->post(route('historico-vacinas.store'), array_replace($dados, ['data_aplicacao' => today()->addDay()->toDateString()]))
            ->assertSessionHasErrors('data_aplicacao');
        $this->post(route('historico-vacinas.store'), array_replace($dados, ['proxima_dose' => $dados['data_aplicacao']]))
            ->assertSessionHasErrors('proxima_dose');
        $this->assertDatabaseCount('historico_vacinas', 0);
    }

    public function test_historico_search_uses_only_the_selected_type(): void
    {
        $pet = Pet::factory()->create(['nome' => 'Pet procurado']);
        $vacina = Vacina::factory()->create(['nome' => 'Vacina procurada', 'lote' => 'LOTE-PROCURADO']);
        $this->veterinario->user->update(['name' => 'Vet procurado']);
        $esperado = HistoricoVacina::create($this->aplicacaoData($pet, $vacina));
        $outroVeterinario = Veterinario::factory()->create([
            'user_id' => User::factory()->veterinario()->create(['name' => 'LOTE-PROCURADO'])->id,
        ]);
        HistoricoVacina::create(array_replace($this->aplicacaoData(
            Pet::factory()->create(['nome' => 'Vacina procurada']),
            Vacina::factory()->create(['nome' => 'Vet procurado', 'lote' => 'Pet procurado']),
        ), ['veterinario_id' => $outroVeterinario->id]));

        foreach (['pet' => 'Pet procurado', 'vacina' => 'Vacina procurada', 'lote' => 'LOTE-PROCURADO', 'veterinario' => 'Vet procurado'] as $tipo => $valor) {
            $this->post(route('historico-vacinas.search'), compact('tipo', 'valor'))
                ->assertOk()->assertViewHas('dados', fn ($dados) => $dados->count() === 1 && $dados->first()->id === $esperado->id);
        }

        $this->post(route('historico-vacinas.search'), ['tipo' => 'pet', 'valor' => 'Inexistente'])
            ->assertOk()->assertViewHas('dados', fn ($dados) => $dados->isEmpty());
        $this->post(route('historico-vacinas.search'), ['tipo' => 'pet', 'valor' => ''])
            ->assertOk()->assertViewHas('dados', fn ($dados) => $dados->count() === 2);
    }

    public function test_vacina_with_applications_cannot_be_deleted(): void
    {
        $historico = HistoricoVacina::factory()->create();
        $this->delete(route('vacina.destroy', $historico->vacina_lote))->assertSessionHas('error');
        $this->assertModelExists($historico->vacina);
        $this->assertModelExists($historico);
    }

    public function test_client_can_read_only_their_own_pet_history(): void
    {
        $historico = HistoricoVacina::factory()->create();
        Prontuario::factory()->create(['atendimento_id' => Atendimento::factory()->create(['pet_id' => $historico->pet_id])]);
        $this->actingAs($historico->pet->cliente);
        $this->get(route('pet.historico', $historico->pet_id))->assertOk()->assertSee($historico->vacina->nome)->assertDontSee('Registrar vacina');
        $this->actingAs(User::factory()->cliente()->create());
        $this->get(route('pet.historico', $historico->pet_id))->assertForbidden();
    }

    public function test_clients_cannot_access_clinical_management_routes(): void
    {
        $this->actingAs(User::factory()->cliente()->create());
        foreach (['atendimento.index', 'prontuario.index', 'vacina.index', 'historico-vacinas.index', 'prontuario.report', 'vacina.chart'] as $route) {
            $this->get(route($route))->assertRedirect('/')->assertSessionHas('error');
        }
        foreach (['atendimento.store', 'prontuario.store', 'vacina.store', 'historico-vacinas.store', 'atendimento.search', 'prontuario.search', 'vacina.search', 'historico-vacinas.search'] as $route) {
            $this->post(route($route), [])->assertRedirect('/');
        }
        $this->assertDatabaseCount('historico_vacinas', 0);
    }

    public function test_admin_can_access_and_manage_all_clinical_cruds(): void
    {
        $this->actingAs(User::factory()->funcionario()->create(['name' => 'admin', 'email' => 'admin@petshop.com']));
        $pet = Pet::factory()->create();
        $atendimentoData = ['pet_id' => $pet->id, 'veterinario_id' => $this->veterinario->id, 'data_atendimento' => '2026-12-05 09:30:00'];
        $vacinaData = ['lote' => 'ADMIN-01', 'nome' => 'Antirrábica', 'fabricante' => 'Fabricante'];

        $this->post(route('atendimento.store'), $atendimentoData)->assertRedirect(route('atendimento.index'));
        $atendimento = Atendimento::sole();
        $prontuarioData = $this->prontuarioData($atendimento);
        $this->post(route('prontuario.store'), $prontuarioData)->assertRedirect(route('prontuario.index'));
        $prontuario = Prontuario::sole();
        $this->post(route('vacina.store'), $vacinaData)->assertRedirect(route('vacina.index'));
        $vacina = Vacina::sole();
        $aplicacaoData = $this->aplicacaoData($pet, $vacina);
        $this->post(route('historico-vacinas.store'), $aplicacaoData)->assertRedirect(route('historico-vacinas.index'));
        $aplicacao = HistoricoVacina::sole();

        $this->get('/')->assertOk()->assertSee('Prontuários')->assertSee('Histórico de Vacinas');
        foreach (['atendimento', 'prontuario', 'vacina', 'historico-vacinas'] as $recurso) {
            $this->get(route($recurso.'.index'))->assertOk();
            $this->get(route($recurso.'.create'))->assertOk();
        }
        foreach (['atendimento' => $atendimento, 'prontuario' => $prontuario, 'vacina' => $vacina, 'historico-vacinas' => $aplicacao] as $recurso => $model) {
            $this->get(route($recurso.'.edit', $model))->assertOk();
        }
        $this->get(route('prontuario.report'))->assertOk()->assertDownload('relatorio_prontuarios.pdf');
        $this->get(route('vacina.chart'))->assertOk();
        $this->get(route('pet.historico', $pet))->assertOk()->assertSee('Registrar vacina');

        $this->put(route('atendimento.update', $atendimento), $atendimentoData)->assertRedirect(route('atendimento.index'));
        $this->put(route('prontuario.update', $prontuario), $prontuarioData)->assertRedirect(route('prontuario.index'));
        $this->put(route('vacina.update', $vacina), $vacinaData)->assertRedirect(route('vacina.index'));
        $this->put(route('historico-vacinas.update', $aplicacao), $aplicacaoData)->assertRedirect(route('historico-vacinas.index'));

        $this->delete(route('historico-vacinas.destroy', $aplicacao))->assertRedirect(route('historico-vacinas.index'));
        $this->delete(route('prontuario.destroy', $prontuario))->assertRedirect(route('prontuario.index'));
        $this->delete(route('atendimento.destroy', $atendimento))->assertRedirect(route('atendimento.index'));
        $this->delete(route('vacina.destroy', $vacina))->assertRedirect(route('vacina.index'));
        $this->assertModelMissing($aplicacao);
        $this->assertModelMissing($prontuario);
        $this->assertModelMissing($atendimento);
        $this->assertModelMissing($vacina);
    }

    public function test_prontuario_report_downloads_an_actual_pdf(): void
    {
        $prontuario = Prontuario::factory()->create();
        $response = $this->get(route('prontuario.report', ['tipo' => 'diagnostico', 'valor' => $prontuario->diagnostico]));
        $response->assertOk()->assertDownload('relatorio_prontuarios.pdf')->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $response->getContent());
    }

    public function test_vacina_chart_aggregates_actual_doses_across_lotes(): void
    {
        $pet = Pet::factory()->create();
        $primeiroLote = Vacina::factory()->create(['nome' => 'Antirrábica']);
        $segundoLote = Vacina::factory()->create(['nome' => 'Antirrábica']);
        $outraVacina = Vacina::factory()->create(['nome' => 'V10']);
        foreach ([$primeiroLote, $primeiroLote, $segundoLote, $outraVacina] as $vacina) {
            HistoricoVacina::create($this->aplicacaoData($pet, $vacina));
        }
        $chart = app(AplicacoesPorVacinaChart::class)->build();
        $this->assertSame(['Antirrábica', 'V10'], $chart->labels());
        $this->assertSame([3, 1], json_decode($chart->dataset(), true));
        $this->get(route('vacina.chart'))->assertOk()->assertSee('Aplicações por vacina');
    }

    public function test_empty_clinical_pages_render_without_errors(): void
    {
        foreach (['atendimento.index', 'atendimento.create', 'prontuario.index', 'prontuario.create', 'vacina.index', 'vacina.create', 'historico-vacinas.index', 'historico-vacinas.create', 'vacina.chart'] as $route) {
            $this->get(route($route))->assertOk();
        }
        $this->get(route('vacina.chart'))->assertSee('Registre uma aplicação de vacina');
    }
}
